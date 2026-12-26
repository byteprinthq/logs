import { Alert, Button, http, PanelLink, useCurrentServer, usePanelLocation, useServerPermission, useServerResources, useServerWebsocketEvent } from '@pterodactyl/sdk';
import { useEffect, useRef, useState } from 'react';
import { address, type Check, type Finding } from './api';
import { useSaid } from './plans';
import type { watcher } from './watch';
import { useWords } from './words';

/** What the panel's own answer about the server says, only where the owner changed something. */
interface Along {
    hint?: boolean;
    words?: string[];
}

/** Above the console: the reason, as soon as a rule knows it. */
export default function Hint() {
    const server = useCurrentServer();
    const lists = useServerPermission('file.read');
    const reads = useServerPermission('file.read-content');
    const uuid = server?.attributes.uuid;
    const said = useSaid<Along>('logs', uuid);
    if (!server || !uuid || !lists || !reads || said?.hint === false) return null;
    return <Reason key={uuid} uuid={uuid} identifier={server.attributes.identifier} own={said?.words} />;
}

/** The lines the panel sends again when the page opens come all at once, and a log file is written a moment later than the console. */
const WAIT = 1500;
/** Not more often than this, however fast faults come. */
const PAUSE = 15_000;

/**
 * Listens to the connection the console has anyway. It asks the server only when a line is a sign of a fault, and once when the server is off as the page
 * opens, because the console of a server that is off is empty.
 */
function Reason({ uuid, identifier, own }: { uuid: string; identifier: string; own?: string[] }) {
    const { data: state } = useServerResources(uuid, (one) => one.attributes.current_state);
    // The panel keeps its console on every page of a server, hidden. Elsewhere lines are only remembered: nothing is loaded, nobody is asked.
    const here = /^\/server\/[^/]+\/?$/.test(usePanelLocation().pathname);
    const shown = useRef(here);
    const later = useRef(false);
    const [been, setBeen] = useState(here);
    if (here && !been) setBeen(true);
    const [one, setOne] = useState<Finding | null>(null);
    const [hidden, setHidden] = useState<string | null>(null);
    const watch = useRef<ReturnType<typeof watcher> | null>(null);
    const waiting = useRef<string[]>([]);
    const timer = useRef<number | undefined>(undefined);
    const last = useRef(0);
    const run = useRef(0);

    const words = own?.join('\n');
    useEffect(() => {
        if (!been) return;
        let alive = true;
        void Promise.all([import('./watch'), import('virtual:signs')]).then(([made, signs]) => {
            if (!alive) return;
            watch.current = made.watcher(signs.default, words ? words.split('\n') : []);
            const lines = waiting.current;
            waiting.current = [];
            lines.forEach(hear);
        }).catch(() => undefined);
        return () => {
            alive = false;
        };
        // `hear` only works with refs.
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [words, been]);
    useEffect(() => () => window.clearTimeout(timer.current), []);

    const ask = (off: boolean) => {
        if (!shown.current) {
            later.current = true;
            return;
        }
        if (timer.current !== undefined) return;
        const turn = run.current;
        timer.current = window.setTimeout(async () => {
            timer.current = undefined;
            last.current = Date.now();
            try {
                const { data } = await http.get<Check>(`${address(uuid)}/check`, { params: { hint: 1 }, timeout: 90_000 });
                // A new run began while the answer was on its way.
                if (turn === run.current) setOne(data.found.find((found) => found.level === 'stop' || (!off && found.level === 'problem')) ?? null);
            } catch {
                // The console works without this.
            }
        }, Math.max(WAIT, last.current + PAUSE - Date.now()));
    };
    const over = () => {
        run.current++;
        later.current = false;
        window.clearTimeout(timer.current);
        timer.current = undefined;
        setOne(null);
        setHidden(null);
    };
    const hear = (line: string) => {
        if (!watch.current) {
            waiting.current.push(line);
            if (waiting.current.length > 2000) waiting.current.splice(0, 1000);
            return;
        }
        const what = watch.current.line(line);
        if (what === 'start') over();
        else if (what === 'sign') ask(false);
    };
    useServerWebsocketEvent('console output', hear);
    useServerWebsocketEvent('daemon message', hear);
    useServerWebsocketEvent('status', (status) => {
        if (status === 'starting') {
            watch.current?.fresh();
            over();
        }
    });
    const opened = useRef(false);
    useEffect(() => {
        shown.current = here;
        if (!here) return;
        if (later.current) {
            later.current = false;
            ask(false);
        }
        if (state === undefined || opened.current) return;
        opened.current = true;
        if (state === 'offline') ask(true);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [state, here]);

    // The words are asked for when there is something to say, not on every page.
    return one && hidden !== `${one.id}${one.title}` ? <Said one={one} identifier={identifier} onHide={() => setHidden(`${one.id}${one.title}`)} /> : null;
}

function Said({ one, identifier, onHide }: { one: Finding; identifier: string; onHide: () => void }) {
    const { t, ready } = useWords();
    if (!ready) return null;
    return (
        <Alert type={one.level === 'stop' ? 'danger' : 'warning'} className='logsx-hint logsx-rise' title={one.title}>
            <p>{one.do}</p>
            <div className='logsx-hint-foot'>
                <PanelLink className='logsx-hint-link' destination={{ extension: 'logs', screen: 'main', params: { id: identifier }, search: { file: one.path, at: one.at } }}>
                    {t('to_logs')}
                </PanelLink>
                <Button.Text size='small' className='logsx-foot-button' onClick={onHide}>
                    {t('hide')}
                </Button.Text>
            </div>
        </Alert>
    );
}
