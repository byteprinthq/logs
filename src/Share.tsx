import { Alert, Button, bytesToString, Checkbox, Dialog, http, Input, Label, queryClient, Select, Spinner, toast } from '@pterodactyl/sdk';
import { useEffect, useMemo, useRef, useState } from 'react';
import { address, refresh, seen, useShares, why, type Kind, type Open, type Preview, type Shared } from './api';
import { fold } from './log';
import LineList, { type ListHandle } from './LineList';
import { copy } from './Viewer';
import { when } from './when';
import { useWords } from './words';
import { mark } from './mark';

const KINDS: Kind[] = ['address', 'password', 'token', 'session', 'email', 'home', 'word'];
const TAKEN = /\[(?:address|password|token|session|email|home|word) \d+\]/;
const HOURS = [1, 24, 72, 168, 720, 2160, 8760];

interface Props {
    uuid: string;
    path: string;
    /** Up to this place in the file. Empty: up to its end. */
    to?: number;
    days: number;
    mclogs: boolean;
    /** Links that work now, and how many the server may have. */
    open: number;
    most: number;
    onClose: () => void;
}

/** One card: look at what will be seen, then a link or a file. */
export function ShareDialog({ uuid, path, to, days, mclogs, open, most, onClose }: Props) {
    const { t, locale } = useWords();
    const [words, setWords] = useState('');
    const [preview, setPreview] = useState<Preview | null>(null);
    const [error, setError] = useState<string | null>(null);
    const [busy, setBusy] = useState<'preview' | 'open' | 'send' | null>('preview');
    const [hours, setHours] = useState(Math.min(168, days * 24));
    const [asking, setAsking] = useState(false);
    const [sure, setSure] = useState(false);
    const [done, setDone] = useState<Shared | null>(null);
    const list = useRef<ListHandle>(null);
    // Sharing waits until the text is on the screen, and every word typed is out of it.
    const [seenId, setSeenId] = useState(0);
    const [out, setOut] = useState('');
    useEffect(() => {
        if (!preview) return;
        const timer = setTimeout(() => setSeenId(preview.id), 600);
        return () => clearTimeout(timer);
    }, [preview]);
    const left = words.trim() !== out.trim();
    const may = preview !== null && seenId === preview.id && busy === null && !error && !left;

    const make = async (also: string) => {
        setBusy('preview');
        setError(null);
        try {
            const more = also.split(',').map((word) => word.trim()).filter((word) => word.length > 1).slice(0, 20);
            const { data } = await http.post<Preview>(`${address(uuid)}/shares`, { path, to, words: more }, { timeout: 90_000 });
            setPreview(data);
            setOut(also);
        } catch (problem) {
            setPreview(null);
            setError(why(problem));
        } finally {
            setBusy(null);
        }
    };
    const started = useRef(false);
    useEffect(() => {
        if (started.current) return;
        started.current = true;
        void make('');
    });

    const lines = useMemo(() => preview?.text.split('\n') ?? [], [preview]);
    const marks = useMemo(() => 'n'.repeat(lines.length), [lines]);
    const rows = useMemo(() => fold({ lines, marks }, { onlyProblems: false, open: () => true }), [lines, marks]);
    const places = useMemo(() => lines.flatMap((line, n) => (TAKEN.test(line) ? [n] : [])), [lines]);
    const [at, setAt] = useState(-1);
    const next = () => {
        const place = places[(at + 1) % places.length]!;
        setAt((at + 1) % places.length);
        list.current?.show(place, true);
    };
    const taken = KINDS.filter((kind) => preview?.counts[kind]);

    const finish = async (what: 'open' | 'send') => {
        if (!preview || !may) return;
        setBusy(what);
        try {
            const { data } = await http.post<Shared>(`${address(uuid)}/shares/${preview.id}/${what}`, what === 'open' ? { hours } : {}, { timeout: 40_000 });
            setDone(data);
            setAsking(false);
            void refresh(uuid);
        } catch (problem) {
            setError(why(problem));
            setAsking(false);
        } finally {
            setBusy(null);
        }
    };
    const save = () => {
        if (!preview) return;
        const link = document.createElement('a');
        link.href = URL.createObjectURL(new Blob([preview.text], { type: 'text/plain' }));
        link.download = `${seen(path.split('/').pop()!).replace(/\.gz$/i, '').replace(/\.(log|txt)$/i, '')}-shared.log`;
        link.click();
        setTimeout(() => URL.revokeObjectURL(link.href), 10_000);
    };
    const span = (count: number) => (count < 24 ? t('hour') : t('days', { count: Math.round(count / 24) }));
    const choices = HOURS.filter((one) => one <= days * 24);
    if (!choices.includes(days * 24)) choices.push(days * 24);

    if (done) {
        return (
            <Dialog open onClose={onClose} title={t('shared')} description={t(done.outside ? 'shared_outside' : 'shared_text', { when: when(done.until, locale) })}>
                <div ref={mark} className='logsx-done logsx-rise'>
                    <Label htmlFor='logsx-link'>{t('link')}</Label>
                    <div className='logsx-done-link'>
                        <Input id='logsx-link' readOnly dir='ltr' value={done.link} onFocus={(event) => event.currentTarget.select()} />
                        <Button onClick={() => void copy(done.link).then((ok) => (ok ? toast.success(t('link_copied')) : toast.error(t('copy_failed'))))}>{t('copy_link')}</Button>
                    </div>
                    {done.stays && <p className='logsx-quiet'>{t('stays_outside')}</p>}
                </div>
                <Dialog.Footer>
                    <Button.Text className='logsx-foot-button' onClick={onClose}>{t('close')}</Button.Text>
                </Dialog.Footer>
            </Dialog>
        );
    }
    return (
        <Dialog open onClose={onClose} title={t('share_title')} description={t('share_about')} preventExternalClose>
            <div ref={mark} className='logsx-sharing'>
                {error && (
                    <Alert type='danger' className='logsx-share-error'>
                        {error}
                    </Alert>
                )}
                {asking ? (
                    <div className='logsx-outside logsx-rise'>
                        <p>{t('outside_about')}</p>
                        <label>
                            <Checkbox checked={sure} onChange={setSure} aria-label={t('outside_sure')} /> {t('outside_sure')}
                        </label>
                    </div>
                ) : !preview ? (
                    !error && (
                        <div className='logsx-wait'>
                            <Spinner />
                        </div>
                    )
                ) : (
                    <>
                        <div className='logsx-taken'>
                            {taken.length ? (
                                <p>
                                    {t('taken')} {taken.map((kind) => t(`kind_${kind}`, { count: preview.counts[kind]! })).join(', ')}.{' '}
                                    <button type='button' className='logsx-link' onClick={next}>
                                        {at < 0 ? t('show_taken') : t('next_taken', { at: at + 1, all: places.length })}
                                    </button>
                                </p>
                            ) : (
                                <p>{t('taken_none')}</p>
                            )}
                            <p>
                                {t('look_through')} {!preview.whole && t('only_end', { size: bytesToString(preview.size) })}
                            </p>
                        </div>
                        <LineList ref={list} fromTop className='logsx-preview' lines={lines} marks={marks} rows={rows} label={t('preview')} marker={TAKEN} current={places[at]} />
                        <form
                            className='logsx-words'
                            onSubmit={(event) => {
                                event.preventDefault();
                                setAt(-1);
                                void make(words);
                            }}
                        >
                            <Label htmlFor='logsx-words'>{t('also')}</Label>
                            <div>
                                <Input id='logsx-words' value={words} placeholder={t('also_example')} maxLength={1500} onChange={(event) => setWords(event.currentTarget.value)} />
                                <Button.Text type='submit' isLoading={busy === 'preview'} disabled={busy !== null}>
                                    {t('take_out')}
                                </Button.Text>
                            </div>
                            {left && words.trim() !== '' && <p className='logsx-quiet'>{t('first_take_out')}</p>}
                        </form>
                        {most < 50 && <p className='logsx-quiet logsx-room'>{t('links_used', { used: open, most })}</p>}
                        <div className='logsx-ends'>
                            <Label htmlFor='logsx-hours'>{t('ends')}</Label>
                            <Select id='logsx-hours' value={hours} options={choices.map((value) => ({ value, label: span(value) }))} onChange={(value) => setHours(Number(value))} />
                        </div>
                    </>
                )}
            </div>
            <Dialog.Footer>
                {asking ? (
                    <>
                        <Button.Text className='logsx-foot-button' onClick={() => setAsking(false)}>{t('back')}</Button.Text>
                        <Button className='logsx-foot-button' isLoading={busy === 'send'} disabled={!sure || !may} onClick={() => void finish('send')}>
                            {t('send_outside')}
                        </Button>
                    </>
                ) : (
                    <div className='logsx-share-actions'>
                        {mclogs && (
                            <Button.Text disabled={!may} onClick={() => setAsking(true)}>
                                mclo.gs
                            </Button.Text>
                        )}
                        <Button.Text disabled={!may} onClick={save}>
                            {t('save_file')}
                        </Button.Text>
                        <Button isLoading={busy === 'open'} disabled={!may} onClick={() => void finish('open')}>
                            {t('make_link')}
                        </Button>
                    </div>
                )}
            </Dialog.Footer>
        </Dialog>
    );
}

/** Links that work now, and a way to end them. */
export function SharedDialog({ uuid, onClose }: { uuid: string; onClose: () => void }) {
    const { t, locale } = useWords();
    const { data, error, isPending } = useShares(uuid, true);
    const [busy, setBusy] = useState<number | null>(null);
    const [sure, setSure] = useState<number | null>(null);
    const withdraw = async (one: Shared) => {
        setBusy(one.id);
        try {
            const { status } = await http.delete(`${address(uuid)}/shares/${one.id}`, { timeout: 40_000 });
            queryClient.setQueryData<{ shares: Shared[]; open: Open[] }>(['logs', uuid, 'shares'], (all) => all && { ...all, shares: all.shares.filter((other) => other.id !== one.id) });
            // 202: over here, but mclo.gs has not deleted it yet.
            if (status === 202) toast.info(t('withdraw_open'));
            else toast.success(t(one.outside ? 'withdrawn_outside' : 'withdrawn'));
        } catch (problem) {
            toast.error(why(problem));
        } finally {
            void refresh(uuid);
            setBusy(null);
            setSure(null);
        }
    };
    return (
        <Dialog open onClose={onClose} title={t('links')} description={t('links_about')}>
            <div ref={mark} className='logsx-links'>
                {isPending ? (
                    <div className='logsx-wait'>
                        <Spinner />
                    </div>
                ) : error ? (
                    <p role='alert'>{why(error)}</p>
                ) : !data.shares.length ? (
                    <p className='logsx-quiet'>{t('no_links')}</p>
                ) : (
                    <ul>
                        {data.shares.map((one) => (
                            <li key={one.id}>
                                <div>
                                    <a href={one.link} target='_blank' rel='noreferrer noopener'>
                                        <bdi>{seen(one.path)}</bdi>
                                    </a>
                                    <span className='logsx-quiet'>
                                        {one.outside ? 'mclo.gs. ' : ''}
                                        {one.by ? t('link_by', { name: one.by, when: when(one.at, locale) }) : when(one.at, locale)}. {t('link_until', { when: when(one.until, locale) })}
                                        {one.stays && ` ${t('stays_outside')}`}
                                    </span>
                                </div>
                                {sure === one.id ? (
                                    <div className='logsx-links-actions logsx-rise' role='group' aria-label={t('withdraw')}>
                                        <p>{t(one.outside ? 'withdraw_sure_outside' : 'withdraw_sure')}</p>
                                        <Button.Text size='small' autoFocus disabled={busy !== null} onClick={() => setSure(null)}>{t('back')}</Button.Text>
                                        <Button.Danger size='small' isLoading={busy === one.id} disabled={busy !== null} onClick={() => void withdraw(one)}>
                                            {t('withdraw')}
                                        </Button.Danger>
                                    </div>
                                ) : (
                                    <div className='logsx-links-actions'>
                                        <Button.Text size='small' onClick={() => void copy(one.link).then((ok) => (ok ? toast.success(t('link_copied')) : toast.error(t('copy_failed'))))}>
                                            {t('copy_link')}
                                        </Button.Text>
                                        {!one.stays && (
                                            <Button.Text size='small' disabled={busy !== null} onClick={() => setSure(one.id)}>
                                                {t('withdraw')}
                                            </Button.Text>
                                        )}
                                    </div>
                                )}
                            </li>
                        ))}
                    </ul>
                )}
                {data && data.open.length > 0 && (
                    <section className='logsx-open-there'>
                        <h3>{t('open_there')}</h3>
                        <p className='logsx-quiet'>{t('open_there_about')}</p>
                        <ul>
                            {data.open.map((one) => (
                                <li key={one.id}>
                                    <div>
                                        <a href={one.link} target='_blank' rel='noreferrer noopener'>
                                            <bdi>{seen(one.path)}</bdi>
                                        </a>
                                        <span className='logsx-quiet'>
                                            {one.reason && t(`reason_${one.reason}`)} {t('ended_when', { when: when(one.since, locale) })} {one.left && t('left_there')}
                                        </span>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    </section>
                )}
            </div>
            <Dialog.Footer>
                <Button.Text className='logsx-foot-button' onClick={onClose}>{t('close')}</Button.Text>
            </Dialog.Footer>
        </Dialog>
    );
}
