import { Alert, Button, Card, PageHeading, ServerContentBlock, Spinner, useCurrentServerRequired, usePanelLocation, usePanelNavigate } from '@pterodactyl/sdk';
import { useQuery } from '@tanstack/react-query';
import { useCallback, useState } from 'react';
import { CONSOLE, read, useAbout, why } from './api';
import Files from './Files';
import Own from './Own';
import Problems from './Problems';
import { SharedDialog, ShareDialog } from './Share';
import Viewer, { type Jump } from './Viewer';
import { useWords } from './words';

export default function Page() {
    const { ready } = useWords();
    return ready ? (
        <Logs />
    ) : (
        <ServerContentBlock title=''>
            <div className='logsx-wait'>
                <Spinner />
            </div>
        </ServerContentBlock>
    );
}

/** Lines of the panel itself say nothing about the server. */
const OF_PANEL = /^\s*$|\[Pterodactyl Daemon\]|^container@pterodactyl~/;

function Logs() {
    const { uuid, identifier } = useCurrentServerRequired().attributes;
    const { t } = useWords();
    const { data, error, isPending, refetch } = useAbout(uuid);
    const search = usePanelLocation().search as Record<string, unknown>;
    const navigate = usePanelNavigate();
    // The address holds what is open, so a link and the back button work.
    const given = typeof search.file === 'string' ? search.file : null;
    const place = Number(search.at);
    const [jump, setJump] = useState<Jump | null>(() => (search.at !== undefined && Number.isFinite(place) ? { at: place, turn: 0 } : null));
    const [sharing, setSharing] = useState<{ to?: number } | null>(null);
    const [links, setLinks] = useState(false);
    const [own, setOwn] = useState(false);

    // Many servers write no file and have only the console. One that never ran has nothing there either.
    const onlyConsole = data !== undefined && data.files.length === 0 && data.console;
    const console = useQuery({ queryKey: ['logs', uuid, 'console'], queryFn: ({ signal }) => read(uuid, CONSOLE, {}, signal), enabled: onlyConsole, retry: false, refetchInterval: (query) => (query.state.data?.lines.some((line) => !OF_PANEL.test(line)) ? false : 10_000) });
    const waits = onlyConsole && console.isPending;
    const nothing = data !== undefined && data.files.length === 0 && (!data.console || (console.data !== undefined && console.data.lines.every((line) => OF_PANEL.test(line))));

    // The first one stays open although newer ones come in.
    const [first, setFirst] = useState<string | null>(null);
    const start = data ? (data.files.find((file) => file.size > 0)?.path ?? data.files[0]?.path ?? (data.console ? CONSOLE : null)) : null;
    if (first === null && start !== null) setFirst(start);
    const open = given ?? first ?? start;

    const select = useCallback(
        (file: string) => {
            setJump(null);
            void navigate({ extension: 'logs', screen: 'main', params: { id: identifier }, search: { file } });
        },
        [navigate, identifier],
    );
    const go = (path: string, at: number) => {
        setJump((old) => ({ at, turn: (old?.turn ?? 0) + 1 }));
        if (path !== open) void navigate({ extension: 'logs', screen: 'main', params: { id: identifier }, search: { file: path } });
        document.querySelector('.logsx-viewer')?.scrollIntoView({ block: 'nearest', behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
    };

    return (
        <ServerContentBlock title={t('title')}>
            <PageHeading title={t('title')} description={t('about')} actions={data?.share && data.share.open + data.share.waiting > 0 ? <Button.Text className='logsx-open-links' onClick={() => setLinks(true)}>{data.share.open > 0 ? t('links_open', { count: data.share.open }) : t('links')}</Button.Text> : undefined} />
            {isPending || waits ? (
                <div className='logsx-wait'>
                    <Spinner />
                </div>
            ) : !data ? (
                <Card className='logsx-problem'>
                    <div className='logsx-problems-head'>
                        <p>{why(error)}</p>
                        <Button onClick={() => void refetch()}>{t('again')}</Button>
                    </div>
                </Card>
            ) : !open || (nothing && !given) ? (
                <div className='logsx-page'>
                    <Alert type='info' className='logsx-none'>
                        {t('no_files')}
                    </Alert>
                    <div>
                        <Button.Text className='logsx-foot-button' onClick={() => setOwn(true)}>{t('own')}</Button.Text>
                    </div>
                </div>
            ) : (
                <div className='logsx-page'>
                    <Problems key={given ?? ''} uuid={uuid} identifier={identifier} path={given} onOwn={() => setOwn(true)} onGo={go} onShare={data.share?.most ? () => setSharing({}) : undefined} />
                    <div className='logsx-read'>
                        <Files files={data.files} console={data.console} selected={open} onSelect={select} />
                        <Viewer key={open} uuid={uuid} path={open} jump={jump} onShare={data.share?.most ? (to) => setSharing({ to }) : undefined} />
                    </div>
                </div>
            )}
            {sharing && data?.share && open && <ShareDialog uuid={uuid} path={open} to={sharing.to} days={data.share.days} mclogs={data.share.mclogs} open={data.share.open} most={data.share.most} onClose={() => setSharing(null)} />}
            {own && <Own uuid={uuid} onClose={() => setOwn(false)} />}
            {links && <SharedDialog uuid={uuid} onClose={() => setLinks(false)} />}
        </ServerContentBlock>
    );
}
