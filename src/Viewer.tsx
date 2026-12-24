import { Button, bytesToString, Input, Spinner, toast, useDebouncedCallback } from '@pterodactyl/sdk';
import { ChevronDown, ChevronUp, Copy, Share2, X } from 'lucide-react';
import { useCallback, useEffect, useMemo, useRef, useState, type ReactNode } from 'react';
import { CONSOLE, find, isAbort, seen as readable, why, type Hits } from './api';
import { fold, hits, lineAt, places, time } from './log';
import LineList, { type ListHandle } from './LineList';
import { useLog } from './useLog';
import { useWords } from './words';

export interface Jump {
    at: number;
    /** Counts up, so the same place can be asked for again. */
    turn: number;
}
interface Props {
    uuid: string;
    path: string;
    jump: Jump | null;
    onShare?: (to?: number) => void;
}

const useRemembered = (key: string, start: boolean): [boolean, (on: boolean) => void] => {
    const [on, setOn] = useState(() => {
        try {
            return (localStorage.getItem(`logsx:${key}`) ?? (start ? '1' : '0')) === '1';
        } catch {
            return start;
        }
    });
    return [
        on,
        (next) => {
            setOn(next);
            try {
                localStorage.setItem(`logsx:${key}`, next ? '1' : '0');
            } catch {
                // A browser that keeps nothing still shows logs.
            }
        },
    ];
};

export async function copy(text: string): Promise<boolean> {
    try {
        await navigator.clipboard.writeText(text);
        return true;
    } catch {
        // Without https browsers have no clipboard for pages, but the old way.
        const field = document.createElement('textarea');
        field.value = text;
        field.style.cssText = 'position:fixed;opacity:0';
        document.body.append(field);
        field.select();
        const done = document.execCommand('copy');
        field.remove();
        return done;
    }
}

export default function Viewer({ uuid, path, jump, onShare }: Props) {
    const { t, locale } = useWords();
    const [live, setLive] = useState(true);
    const [onlyProblems, setOnlyProblems] = useState(false);
    const [times, setTimes] = useRemembered('times', true);
    const [wrap, setWrap] = useRemembered('wrap', true);
    const [text, setText] = useState('');
    const [needle, setNeedle] = useState('');
    const [current, setCurrent] = useState(-1);
    const [opened, setOpened] = useState<ReadonlySet<number>>(new Set());
    const [picked, setPicked] = useState<[number, number] | null>(null);
    const [down, setDown] = useState(true);
    const [whole, setWhole] = useState<{ about: string; hits: Hits | null; error?: string } | null>(null);
    const list = useRef<ListHandle>(null);
    const start = useRef(jump?.at);
    const log = useLog(uuid, path, live, start.current);
    const { part } = log;
    const target = useRef<number | null>(jump?.at ?? null);
    const seen = useRef(0);
    const search = useRef<AbortController | null>(null);

    const all = useMemo(() => (part ? places(part) : new Float64Array(1)), [part]);
    const found = useMemo(() => (part && needle ? hits(part.lines, needle) : []), [part, needle]);
    const rows = useMemo(() => {
        if (!part) return [];
        const hit = new Set(found.length < 5000 ? found : []);
        const at = target.current === null ? -1 : lineAt(all, target.current);
        return fold(part, { onlyProblems, open: (line) => hit.has(line) || line === current || line === at, opened: (head) => opened.has(all[head]!) });
    }, [part, all, onlyProblems, found, opened, current]);
    const shownHits = useMemo(() => {
        if (!onlyProblems) return found;
        const visible = new Set(rows.map((row) => row.line));
        return found.filter((line) => visible.has(line));
    }, [found, rows, onlyProblems]);

    // Lines that came in while somebody reads further up.
    const end = part?.to ?? 0;
    useEffect(() => {
        if (down) seen.current = end;
    }, [down, end]);
    const fresh = useMemo(() => {
        if (down || !part || !log.atEnd || seen.current === 0) return 0;
        const first = lineAt(all, seen.current);
        return first < 0 ? 0 : part.lines.length - first;
    }, [down, part, all, log.atEnd]);

    // Somebody asks for a place: a problem, or a hit in the whole file.
    const go = useCallback(
        (at: number) => {
            target.current = at;
            setOnlyProblems(false);
            setDown(false);
            const line = part ? lineAt(all, at) : -1;
            if (line >= 0) {
                setCurrent(line);
                requestAnimationFrame(() => list.current?.show(line));
            } else void log.open(at);
        },
        [part, all, log.open],
    );
    const turn = useRef(jump?.turn);
    useEffect(() => {
        if (jump && jump.turn !== turn.current) {
            turn.current = jump.turn;
            go(jump.at);
        }
    }, [jump, go]);
    useEffect(() => {
        if (!part || target.current === null) return;
        const line = lineAt(all, target.current);
        target.current = null;
        if (line < 0) return;
        setCurrent(line);
        setDown(false);
        // Rows are drawn first, then there is a place to go to.
        requestAnimationFrame(() => requestAnimationFrame(() => list.current?.show(line)));
    }, [part, all]);
    // Numbers of lines change when others come in above them.
    const former = useRef(all);
    useEffect(() => {
        const old = former.current;
        former.current = all;
        if (old === all || old.length < 2 || old[0] === all[0]) return;
        const move = (line: number) => (line < 0 ? -1 : lineAt(all, old[line]!));
        setCurrent((line) => (target.current === null && old.length > line ? move(line) : line));
        setPicked((pair) => (pair && move(pair[0]) >= 0 && move(pair[1]) >= 0 ? [move(pair[0]), move(pair[1])] : null));
    }, [all]);

    const typed = useDebouncedCallback((next: string) => {
        setNeedle(next);
        setWhole(null);
        const first = part && next ? hits(part.lines, next) : [];
        const last = first[first.length - 1];
        setCurrent(last ?? -1);
        if (last !== undefined) requestAnimationFrame(() => list.current?.show(last));
    }, 220);
    const step = (by: 1 | -1) => {
        if (!shownHits.length) return;
        const at = shownHits.indexOf(current);
        const next = shownHits[(at < 0 ? (by > 0 ? 0 : shownHits.length - 1) : at + by + shownHits.length) % shownHits.length]!;
        setCurrent(next);
        requestAnimationFrame(() => list.current?.show(next, true));
    };
    const searchWhole = async (question: { text: string } | { problems: 1 }) => {
        search.current?.abort();
        const mine = (search.current = new AbortController());
        const about = 'text' in question ? question.text : '';
        setWhole({ about, hits: null });
        try {
            const answer = await find(uuid, path, question, mine.signal);
            setWhole({ about, hits: answer });
        } catch (error) {
            if (!isAbort(error)) setWhole({ about, hits: null, error: why(error) });
        }
    };
    useEffect(() => () => search.current?.abort(), []);

    const toggle = (head: number) => {
        const place = all[head]!;
        setOpened((old) => {
            const next = new Set(old);
            if (!next.delete(place)) next.add(place);
            return next;
        });
    };
    const copyNow = async () => {
        if (!part) return;
        const lines: string[] = [];
        if (picked) {
            // The trace under a line comes along.
            let last = picked[1] + 1;
            while (last < part.lines.length && 'sc'.includes(part.marks[last]!)) last++;
            lines.push(...part.lines.slice(picked[0], last));
        } else {
            const starts = new Set(rows.map((row) => row.line));
            let on = false;
            part.lines.forEach((line, n) => {
                on = !onlyProblems || starts.has(n) || (on && 'sc'.includes(part.marks[n]!));
                if (on) lines.push(line);
            });
        }
        if (await copy(lines.join('\n'))) toast.success(t('copied', { count: lines.length }));
        else toast.error(t('copy_failed'));
    };

    const partial = part !== null && (part.from > 0 || !log.atEnd) && path !== CONSOLE;
    const count = shownHits.length;
    const at = shownHits.indexOf(current);
    const number = new Intl.NumberFormat(locale);
    const packed = path.toLowerCase().endsWith('.gz');

    return (
        <section className='logsx-viewer' aria-label={path === CONSOLE ? t('console') : readable(path)}>
            <div className='logsx-bar'>
                <div className='logsx-search'>
                    <Input
                        type='search'
                        value={text}
                        placeholder={t('search')}
                        aria-label={t('search')}
                        onChange={(event) => {
                            setText(event.currentTarget.value);
                            typed(event.currentTarget.value);
                        }}
                        onKeyDown={(event) => {
                            if (event.key === 'Enter') {
                                event.preventDefault();
                                step(event.shiftKey ? -1 : 1);
                            }
                        }}
                    />
                    {needle && (
                        <span className='logsx-count logsx-pop' role='status'>
                            {count ? <bdi>{at < 0 ? number.format(count) : `${number.format(at + 1)} / ${number.format(count)}`}</bdi> : t('no_hits')}
                        </span>
                    )}
                    {needle && count > 0 && (
                        <>
                            <button type='button' className='logsx-plain' aria-label={t('hit_before')} title={t('hit_before')} onClick={() => step(-1)}>
                                <ChevronUp aria-hidden />
                            </button>
                            <button type='button' className='logsx-plain' aria-label={t('hit_after')} title={t('hit_after')} onClick={() => step(1)}>
                                <ChevronDown aria-hidden />
                            </button>
                        </>
                    )}
                </div>
                <div className='logsx-switches' role='group' aria-label={t('view')}>
                    <Toggle on={onlyProblems} onChange={setOnlyProblems}>
                        {t('only_problems')}
                    </Toggle>
                    <Toggle on={times} onChange={setTimes}>
                        {t('show_times')}
                    </Toggle>
                    <Toggle on={wrap} onChange={setWrap}>
                        {t('wrap')}
                    </Toggle>
                    {!packed && (
                        <Toggle on={live} onChange={setLive} dot>
                            {t('live')}
                        </Toggle>
                    )}
                </div>
                <div className='logsx-actions'>
                    <Button.Text size='small' className='logsx-copy' disabled={!part?.lines.length} onClick={() => void copyNow()}>
                        <Copy aria-hidden />
                        {picked ? t('copy_picked') : t('copy')}
                    </Button.Text>
                    {onShare && (
                        <Button size='small' className='logsx-share' disabled={!part?.lines.length} onClick={() => onShare(part && !log.atEnd ? part.to : undefined)}>
                            <Share2 aria-hidden />
                            {t('share')}
                        </Button>
                    )}
                </div>
            </div>
            {partial && (needle || onlyProblems) && !whole && (
                <p className='logsx-partial logsx-pop'>
                    {t('partial', { size: bytesToString(part.to - part.from) })}{' '}
                    <button type='button' className='logsx-link' onClick={() => void searchWhole(needle ? { text: needle } : { problems: 1 })}>
                        {t('search_whole')}
                    </button>
                </p>
            )}
            {whole && <WholeFile result={whole} onGo={go} onClose={() => { search.current?.abort(); setWhole(null); }} />}
            {log.error && part && (
                <p className='logsx-trouble' role='alert'>
                    {log.error}
                </p>
            )}
            <div className='logsx-frame' aria-busy={log.busy !== null || undefined}>
                {!part ? (
                    <div className='logsx-wait'>
                        {log.error ? (
                            <>
                                <p>{log.error}</p>
                                <Button onClick={() => void log.open()}>{t('again')}</Button>
                            </>
                        ) : (
                            <Spinner />
                        )}
                    </div>
                ) : !part.lines.length ? (
                    <div className='logsx-wait'>
                        <p>{t('empty_file')}</p>
                    </div>
                ) : !rows.length ? (
                    <div className='logsx-wait'>
                        <p>{t('no_problems_here')}</p>
                        <Button.Text onClick={() => setOnlyProblems(false)}>{t('show_all')}</Button.Text>
                    </div>
                ) : (
                    <LineList
                        ref={list}
                        lines={part.lines}
                        marks={part.marks}
                        places={all}
                        rows={rows}
                        label={t('lines_label')}
                        times={times}
                        wrap={wrap}
                        needle={needle}
                        current={current}
                        picked={picked}
                        onPick={setPicked}
                        onOpen={toggle}
                        onAtEnd={setDown}
                        onCopy={() => void copyNow()}
                        before={
                            part.from > 0 ? (
                                <div className='logsx-more'>
                                    <Button.Text size='small' isLoading={log.busy === 'earlier'} onClick={() => void log.earlier()}>
                                        {t('earlier')}
                                    </Button.Text>
                                    <span dir='auto'>{t('above', { size: bytesToString(part.from) })}</span>
                                </div>
                            ) : undefined
                        }
                        after={
                            part.limit ? (
                                <div className='logsx-more'>
                                    <span dir='auto'>{t('limit')}</span>
                                </div>
                            ) : part.broken ? (
                                <div className='logsx-more'>
                                    <span dir='auto'>{t('broken')}</span>
                                </div>
                            ) : !log.atEnd ? (
                                <div className='logsx-more'>
                                    <Button.Text size='small' isLoading={log.busy === 'later'} onClick={() => void log.later()}>
                                        {t('later')}
                                    </Button.Text>
                                    <Button.Text size='small' onClick={() => { setDown(true); void log.open().then(() => list.current?.end()); }}>
                                        {t('to_end')}
                                    </Button.Text>
                                </div>
                            ) : undefined
                        }
                    />
                )}
                {part && !down && log.atEnd && rows.length > 0 && (
                    <button type='button' className='logsx-down logsx-pop' onClick={() => list.current?.end()}>
                        {fresh > 0 ? t('new_lines', { count: fresh }) : t('to_end')}
                    </button>
                )}
            </div>
            <p className='logsx-foot'>
                {part && (
                    <>
                        <span>{t('lines', { count: part.lines.length })}</span>
                        {part.size !== null && part.size > 0 && path !== CONSOLE && (
                            <span>{partial ? t('of_size', { size: bytesToString(part.to - part.from), all: bytesToString(part.size) }) : bytesToString(part.size)}</span>
                        )}
                        {live && !packed && log.atEnd && log.pause > 10_000 && <span>{t('slow_follow', { seconds: Math.round(log.pause / 1000) })}</span>}
                        {picked && (
                            <button type='button' className='logsx-link' onClick={() => setPicked(null)}>
                                {t('unpick')}
                            </button>
                        )}
                    </>
                )}
            </p>
        </section>
    );
}

function Toggle({ on, onChange, dot, children }: { on: boolean; onChange: (on: boolean) => void; dot?: boolean; children: ReactNode }) {
    return (
        <button type='button' className='logsx-toggle' aria-pressed={on} onClick={() => onChange(!on)}>
            {dot && <span className='logsx-dot' data-on={on || undefined} aria-hidden />}
            {children}
        </button>
    );
}

function WholeFile({ result, onGo, onClose }: { result: { about: string; hits: Hits | null; error?: string }; onGo: (at: number) => void; onClose: () => void }) {
    const { t } = useWords();
    const { hits: answer, error, about } = result;
    // The newest hit is usually the one that matters.
    const newest = useMemo(() => [...(answer?.hits ?? [])].reverse(), [answer]);
    const [shown, setShown] = useState(100);
    return (
        <div className='logsx-whole logsx-rise'>
            <div className='logsx-whole-head'>
                <p role='status'>
                    {error ?? (!answer ? t('searching') : !answer.found ? t('nothing_found') : answer.found > answer.hits.length ? t('found_last', { count: answer.found, shown: answer.hits.length }) : t('found', { count: answer.found }))}
                    {answer?.early && ` ${t('early')}`}
                    {answer?.cut && ` ${t('limit')}`}
                </p>
                {!answer && !error && <Spinner size='small' />}
                <button type='button' className='logsx-plain' aria-label={t('close')} title={t('close')} onClick={onClose}>
                    <X aria-hidden />
                </button>
            </div>
            {newest.length > 0 && (
                <ol dir='ltr' aria-label={about || t('only_problems')}>
                    {newest.slice(0, shown).map((hit) => (
                        <li key={hit.at}>
                            <button type='button' className='logsx-hit' data-mark={hit.mark} onClick={() => onGo(hit.at)}>
                                <span className='logsx-hit-line'>{hit.line}</span>
                                <span className='logsx-hit-text'>{time(hit.text).filter(Boolean).join(' ')}</span>
                            </button>
                        </li>
                    ))}
                </ol>
            )}
            {newest.length > shown && (
                <Button.Text size='small' onClick={() => setShown(shown + 200)}>
                    {t('more')}
                </Button.Text>
            )}
        </div>
    );
}
