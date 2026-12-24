import { Button, bytesToString } from '@pterodactyl/sdk';
import { ChevronDown, SquareTerminal } from 'lucide-react';
import { useMemo, useState } from 'react';
import { CONSOLE, seen, type LogFile } from './api';
import { useWords } from './words';

interface Props {
    files: LogFile[];
    console: boolean;
    selected: string;
    onSelect: (path: string) => void;
}

const day = (date: Date) => new Date(date.getFullYear(), date.getMonth(), date.getDate()).getTime();

/** Everything there is to read, newest first, by day. On a phone it is one line that opens. */
export default function Files({ files, console: hasConsole, selected, onSelect }: Props) {
    const { t, locale } = useWords();
    const [open, setOpen] = useState(false);
    const [shown, setShown] = useState(60);
    const days = useMemo(() => {
        const all: { title: string; files: LogFile[] }[] = [];
        const today = day(new Date());
        const near = new Intl.RelativeTimeFormat(locale, { numeric: 'auto' });
        const far = new Intl.DateTimeFormat(locale, { dateStyle: 'medium' });
        for (const file of files.slice(0, shown)) {
            const at = new Date(file.at);
            const ago = Math.round((today - day(at)) / 86_400_000);
            const word = ago === 0 || ago === 1 ? near.format(-ago, 'day') : far.format(at);
            const title = word.charAt(0).toLocaleUpperCase(locale) + word.slice(1);
            if (all[all.length - 1]?.title === title) all[all.length - 1]!.files.push(file);
            else all.push({ title, files: [file] });
        }
        return all;
    }, [files, shown, locale]);
    const clock = new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' });
    const pick = (path: string) => {
        setOpen(false);
        onSelect(path);
    };

    return (
        <nav className='logsx-files' aria-label={t('files')} data-open={open || undefined}>
            <button type='button' className='logsx-files-now' aria-expanded={open} onClick={() => setOpen(!open)}>
                <bdi>{selected === CONSOLE ? t('console') : selected}</bdi>
                <ChevronDown aria-hidden />
            </button>
            <div className='logsx-files-all'>
                {hasConsole && (
                    <button type='button' className='logsx-file' aria-current={selected === CONSOLE || undefined} onClick={() => pick(CONSOLE)}>
                        <span className='logsx-file-name'>
                            <SquareTerminal aria-hidden />
                            {t('console')}
                        </span>
                        <span className='logsx-file-about'>{t('console_about')}</span>
                    </button>
                )}
                {days.map(({ title, files: here }) => (
                    <section key={title}>
                        <h3>{title}</h3>
                        <ul>
                            {here.map((file) => {
                                const cut = file.path.lastIndexOf('/');
                                return (
                                    <li key={file.path}>
                                        <button type='button' className='logsx-file' data-kind={file.kind} aria-current={selected === file.path || undefined} title={seen(file.path)} onClick={() => pick(file.path)}>
                                            <span className='logsx-file-name'>
                                                {file.kind === 'crash' && <span className='logsx-dot' data-level='stop' role='img' aria-label={t('crash')} />}
                                                <bdi>{seen(file.path.slice(cut + 1))}</bdi>
                                            </span>
                                            <span className='logsx-file-about'>
                                                <bdi>{clock.format(new Date(file.at))}</bdi>
                                                <bdi>{bytesToString(file.size)}</bdi>
                                                {cut > 0 && file.path.slice(0, cut) !== 'logs' && <bdi className='logsx-file-folder'>{seen(file.path.slice(0, cut))}</bdi>}
                                            </span>
                                        </button>
                                    </li>
                                );
                            })}
                        </ul>
                    </section>
                ))}
                {files.length > shown && (
                    <Button.Text size='small' className='logsx-files-more' onClick={() => setShown(shown + 100)}>
                        {t('more')}
                    </Button.Text>
                )}
            </div>
        </nav>
    );
}
