import { useCallback, useEffect, useRef, useState } from 'react';
import { CONSOLE, isAbort, read, why } from './api';
import { join, type Part } from './log';

const BIG = 32 * 1024 * 1024;

/** Reads on this often, and more seldom for a large file that takes long: each look sends all of it through the node. */
const pause = (took: number, size: number) => (size > BIG ? Math.min(60_000, Math.max(15_000, took * 10)) : Math.min(8000, Math.max(2500, took * 2)));

export interface Log {
    part: Part | null;
    error: string | null;
    /** What is being fetched. */
    busy: 'open' | 'earlier' | 'later' | null;
    atEnd: boolean;
    pause: number;
    open: (at?: number) => Promise<void>;
    earlier: () => Promise<void>;
    later: () => Promise<void>;
}

/** The stretch of a file that is on the page. */
export function useLog(uuid: string, path: string, live: boolean, start?: number): Log {
    const [part, setPart] = useState<Part | null>(null);
    const [error, setError] = useState<string | null>(null);
    const [busy, setBusy] = useState<Log['busy']>('open');
    const [wait, setWait] = useState(3000);
    const now = useRef<Part | null>(null);
    now.current = part;
    const stop = useRef<AbortController | null>(null);

    const run = useCallback(async (what: Log['busy'], work: (signal: AbortSignal) => Promise<Part | null>) => {
        stop.current?.abort();
        const mine = (stop.current = new AbortController());
        setBusy(what);
        try {
            const next = await work(mine.signal);
            if (mine.signal.aborted) return;
            if (next) setPart(next);
            setError(null);
        } catch (problem) {
            if (!mine.signal.aborted && !isAbort(problem)) setError(why(problem));
        } finally {
            if (stop.current === mine) {
                stop.current = null;
                setBusy(null);
            }
        }
    }, []);

    const open = useCallback((at?: number) => run('open', (signal) => read(uuid, path, at === undefined ? {} : { at }, signal)), [run, uuid, path]);
    const earlier = useCallback(
        () =>
            run('earlier', async (signal) => {
                const old = now.current;
                return old && old.from > 0 ? join(await read(uuid, path, { to: old.from, bytes: 2 * 1024 * 1024 }, signal), old, 'first') : null;
            }),
        [run, uuid, path],
    );
    const onward = useCallback(
        async (signal: AbortSignal): Promise<Part | null> => {
            const old = now.current;
            if (!old) return null;
            const last = old.sizes[old.sizes.length - 1] ?? 0;
            // A line without an end comes again as a whole, but not one that is larger than what is read at once.
            const from = old.open && last <= 1024 * 1024 ? old.to - last : old.to;
            const next = await read(uuid, path, { from, bytes: 2 * 1024 * 1024 }, signal);
            if (next.afresh) return next;
            // Nothing new: the page is not drawn again for that.
            if (next.to === old.to && next.size === old.size) return null;
            return next.lines.length ? join(old, next, 'second') : { ...old, size: next.size ?? old.size };
        },
        [uuid, path],
    );
    const later = useCallback(() => run('later', onward), [run, onward]);

    useEffect(() => {
        setPart(null);
        void open(start);
        return () => stop.current?.abort();
    }, [open, start]);

    const packed = path.toLowerCase().endsWith('.gz');
    const atEnd = part !== null && (part.size === null ? false : part.to >= part.size);
    const follows = live && !packed && atEnd && part !== null;
    useEffect(() => {
        if (!follows) return;
        let timer = 0;
        const mine = new AbortController();
        const look = async () => {
            let next = 3000;
            if (!document.hidden && !stop.current) {
                const begin = performance.now();
                try {
                    const more = path === CONSOLE ? await read(uuid, path, {}, mine.signal) : await onward(mine.signal);
                    if (mine.signal.aborted) return;
                    const old = now.current;
                    if (more && !(path === CONSOLE && old && more.lines.join('\n') === old.lines.join('\n'))) setPart(more);
                    setError(null);
                    next = pause(performance.now() - begin, (more ?? old)?.size ?? 0);
                } catch (problem) {
                    if (mine.signal.aborted || isAbort(problem)) return;
                    setError(why(problem));
                    next = 15_000;
                }
                setWait(next);
            }
            timer = window.setTimeout(look, next);
        };
        timer = window.setTimeout(look, 3000);
        return () => {
            mine.abort();
            clearTimeout(timer);
        };
    }, [follows, onward, uuid, path]);

    return { part, error, busy, atEnd, pause: wait, open, earlier, later };
}
