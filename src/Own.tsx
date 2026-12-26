import { Button, Dialog, http, Input, Label } from '@pterodactyl/sdk';
import { useRef, useState } from 'react';
import { address, why, type Check } from './api';
import { useWords } from './words';
import { mark } from './mark';

const MOST = 4 * 1024 * 1024;

/** A packed log is opened here, so only the text goes to the panel. Null: more than we take. */
async function textOf(file: File): Promise<string | null> {
    if (file.size > MOST) return null;
    const packed = /\.gz$/i.test(file.name);
    const reader = (packed ? file.stream().pipeThrough(new DecompressionStream('gzip')) : file.stream()).getReader();
    const parts: Uint8Array<ArrayBuffer>[] = [];
    let size = 0;
    for (;;) {
        const { done, value } = await reader.read();
        if (done) break;
        size += value.length;
        if (size > MOST) {
            void reader.cancel();
            return null;
        }
        parts.push(value as Uint8Array<ArrayBuffer>);
    }
    const bytes = new Uint8Array(await new Blob(parts).arrayBuffer());
    // Two of these at the start: Windows wrote it with two bytes for each sign.
    const wide = bytes[0] === 0xff && bytes[1] === 0xfe;
    const text = new TextDecoder(wide ? 'utf-16le' : 'utf-8').decode(bytes);
    if (text.slice(0, 4000).includes('\0')) throw new Error('binary');
    return text;
}

/** Any log, pasted or picked. The answer is shown and nothing is kept, neither here nor on the panel. */
export default function Own({ uuid, onClose }: { uuid: string; onClose: () => void }) {
    const { t } = useWords();
    const [text, setText] = useState('');
    const [path, setPath] = useState('');
    const [name, setName] = useState('');
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState<string | null>(null);
    const [found, setFound] = useState<Check | null>(null);
    const picker = useRef<HTMLInputElement>(null);

    const change = () => {
        setError(null);
        setFound(null);
    };
    const pick = async (file: File | undefined) => {
        if (!file) return;
        change();
        try {
            const read = await textOf(file);
            if (read === null) return setError(t('own_big', { size: MOST / 1024 / 1024 }));
            setText(read);
            setPath('');
            setName(file.name);
        } catch {
            setError(t('own_unreadable'));
        }
    };
    const check = async () => {
        change();
        if (!path.trim() && new Blob([text]).size > MOST) return setError(t('own_big', { size: MOST / 1024 / 1024 }));
        setBusy(true);
        try {
            setFound((await http.post<Check>(`${address(uuid)}/inspect`, path.trim() ? { path: path.trim() } : { text }, { timeout: 90_000 })).data);
        } catch (problem) {
            setError(why(problem));
        } finally {
            setBusy(false);
        }
    };

    return (
        <Dialog open onClose={onClose} title={t('own')} description={t('own_about')} preventExternalClose>
            <div ref={mark} className='logsx-sharing logsx-own'>
                <div>
                    <Label htmlFor='logsx-own-text'>{t('own_text')}</Label>
                    <textarea
                        id='logsx-own-text'
                        dir='ltr'
                        spellCheck={false}
                        // A box with millions of letters holds the browser, so a picked file only shows its name.
                        value={name ? '' : text}
                        placeholder={name}
                        disabled={path.trim() !== ''}
                        onChange={(event) => {
                            change();
                            setName('');
                            setText(event.target.value);
                        }}
                    />
                    <input ref={picker} type='file' hidden accept='.log,.txt,.gz,.out,.err,text/plain' onChange={(event) => void pick(event.target.files?.[0]).finally(() => (event.target.value = ''))} />
                    <Button.Text size='small' className='logsx-foot-button' onClick={() => picker.current?.click()}>{t('own_pick')}</Button.Text>
                </div>
                <div>
                    <Label htmlFor='logsx-own-path'>{t('own_path')}</Label>
                    <Input
                        id='logsx-own-path'
                        dir='ltr'
                        value={path}
                        placeholder={t('own_path_example')}
                        onChange={(event) => {
                            change();
                            setPath(event.target.value);
                        }}
                    />
                </div>
                {error && <p role='alert'>{error}</p>}
                {found && (
                    <div className='logsx-rise' role='status'>
                        {found.found.length ? (
                            <ol className='logsx-findings'>
                                {found.found.map((one) => (
                                    <li key={`${one.id}${one.title}`} className='logsx-finding'>
                                        <h3>
                                            <span className='logsx-dot' data-level={one.level} role='img' aria-label={t(`level_${one.level}`)} />
                                            {one.title}
                                        </h3>
                                        <p>{one.do}</p>
                                        <p className='logsx-quote' dir='ltr'>{one.line}</p>
                                    </li>
                                ))}
                            </ol>
                        ) : (
                            <>
                                <p>{t('own_nothing')} {found.errors.length > 0 && t('own_errors')}</p>
                                {found.errors.map((one) => (
                                    <p key={one.at} className='logsx-quote' dir='ltr'>{one.line}</p>
                                ))}
                            </>
                        )}
                    </div>
                )}
            </div>
            <Dialog.Footer>
                <Button.Text className='logsx-foot-button' onClick={onClose}>{t('close')}</Button.Text>
                <Button className='logsx-foot-button' isLoading={busy} disabled={busy || (!text.trim() && !path.trim())} onClick={() => void check()}>{t('own_check')}</Button>
            </Dialog.Footer>
        </Dialog>
    );
}
