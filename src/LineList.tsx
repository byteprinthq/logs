import { ChevronRight } from 'lucide-react';
import { useCallback, useEffect, useImperativeHandle, useLayoutEffect, useMemo, useRef, useState, type KeyboardEvent, type MouseEvent, type ReactNode, type Ref } from 'react';
import { lineAt, time, type Row } from './log';
import { useWords } from './words';

export interface ListHandle {
    /** Brings a line into view. */
    show: (line: number, smooth?: boolean) => void;
    end: () => void;
}
interface Props {
    lines: readonly string[];
    marks: string;
    /** Where each line begins in the file, so that one stays at the same line when others come in above it. */
    places?: Float64Array;
    rows: readonly Row[];
    label: string;
    times?: boolean;
    wrap?: boolean;
    needle?: string;
    /** Marks other places, for example what was taken out. */
    marker?: RegExp;
    /** The hit one is looking at. */
    current?: number;
    picked?: readonly [number, number] | null;
    onPick?: (picked: [number, number] | null) => void;
    onOpen?: (line: number) => void;
    onAtEnd?: (atEnd: boolean) => void;
    onCopy?: () => void;
    before?: ReactNode;
    after?: ReactNode;
    /** Opens at its first line instead of its last. */
    fromTop?: boolean;
    className?: string;
    ref?: Ref<ListHandle>;
}

const HEIGHT = 20;
/** Space at both sides of a line. Same numbers as in styles.css. */
const SIDES = 28;
const MORE = 12;

const escape = (text: string) => text.replace(/[\\^$.*+?()[\]{}|]/g, '\\$&');

/** Shows any number of lines: only those in view are drawn. */
export default function LineList({ lines, marks, places, rows, label, times = true, wrap = true, needle = '', marker, current, picked, onPick, onOpen, onAtEnd, onCopy, before, after, fromTop = false, className = '', ref }: Props) {
    const { t, locale } = useWords();
    const box = useRef<HTMLDivElement>(null);
    const body = useRef<HTMLDivElement>(null);
    const ruler = useRef<HTMLSpanElement>(null);
    const [view, setView] = useState({ top: 0, height: 600 });
    const [columns, setColumns] = useState(0);
    // Letters twice as wide as others break the grid: such lines are measured.
    const [measured, setMeasured] = useState<ReadonlyMap<string, number>>(new Map());
    const atEnd = useRef(!fromTop);

    useLayoutEffect(() => {
        const outside = box.current!;
        const look = () => {
            const sign = ruler.current!.getBoundingClientRect().width / 100 || 7.8;
            setColumns(Math.max(10, Math.floor((outside.clientWidth - SIDES) / sign + 0.01)));
            setView((old) => (old.height === outside.clientHeight ? old : { ...old, height: outside.clientHeight }));
        };
        look();
        const watch = new ResizeObserver(look);
        watch.observe(outside);
        return () => watch.disconnect();
    }, []);
    useEffect(() => setMeasured(new Map()), [columns, wrap, times]);

    const tops = useMemo(() => {
        const all = new Float64Array(rows.length + 1);
        rows.forEach((row, n) => {
            const text = lines[row.line] ?? '';
            // As long as letters are plain, a line takes as many rows as its letters need.
            const length = text.length + (row.times > 1 || row.opened ? 12 : 0) - (times ? 0 : time(text)[0].length);
            const high = row.steps || !wrap || !columns ? HEIGHT : (measured.get(`${row.line}:${text.length}`) ?? Math.max(1, Math.ceil(length / columns)) * HEIGHT);
            all[n + 1] = all[n]! + high;
        });
        return all;
    }, [rows, lines, columns, wrap, times, measured]);
    const total = tops[rows.length]!;

    const rowAt = useCallback(
        (top: number) => {
            let low = 0;
            let high = Math.max(0, rows.length - 1);
            while (low < high) {
                const middle = (low + high + 1) >> 1;
                if (tops[middle]! <= top) low = middle;
                else high = middle - 1;
            }
            return low;
        },
        [rows.length, tops],
    );
    const offset = () => body.current?.offsetTop ?? 0;
    const first = Math.max(0, rowAt(view.top) - MORE);
    const last = Math.min(rows.length, rowAt(view.top + view.height) + MORE);

    // What one was reading stays where it is when lines come in above or below it.
    const anchor = useRef<{ line: number; at: number; top: number } | null>(null);
    const drawn = useRef(lines);
    useLayoutEffect(() => {
        const outside = box.current!;
        if (atEnd.current) outside.scrollTop = outside.scrollHeight;
        else if (drawn.current !== lines && anchor.current && places) {
            const { at, top } = anchor.current;
            const line = lineAt(places, at);
            const row = line < 0 ? -1 : rows.findIndex((one) => one.line >= line);
            if (row >= 0) outside.scrollTop = offset() + tops[row]! - top;
        }
        drawn.current = lines;
    }, [rows, lines, tops, places]);

    useLayoutEffect(() => {
        if (!wrap || !columns) return;
        let next: Map<string, number> | null = null;
        for (const element of body.current!.querySelectorAll<HTMLElement>('[data-row]')) {
            const row = rows[Number(element.dataset.row)];
            if (!row || row.steps) continue;
            const high = element.getBoundingClientRect().height;
            const n = Number(element.dataset.row);
            if (Math.abs(high - (tops[n + 1]! - tops[n]!)) > 1) (next ??= new Map(measured)).set(`${row.line}:${lines[row.line]!.length}`, high);
        }
        if (next) setMeasured(next);
    }, [first, last, tops, rows, lines, columns, wrap, measured]);

    const scrolled = () => {
        const outside = box.current!;
        const top = Math.max(0, outside.scrollTop - offset());
        const end = outside.scrollHeight - outside.scrollTop - outside.clientHeight < 24;
        if (end !== atEnd.current) onAtEnd?.(end);
        atEnd.current = end;
        const row = rows[rowAt(top)];
        anchor.current = row ? { line: row.line, at: places?.[row.line] ?? 0, top: tops[rowAt(top)]! - top } : null;
        setView({ top, height: outside.clientHeight });
    };
    const show = useCallback(
        (line: number, smooth = false) => {
            const outside = box.current!;
            let row = rows.findIndex((one) => one.line > line) - 1;
            if (row < -1) row = rows.length - 1;
            if (row < 0) row = 0;
            const top = offset() + (tops[row] ?? 0);
            const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (top < outside.scrollTop + 40 || top > outside.scrollTop + outside.clientHeight - 60) {
                atEnd.current = false;
                outside.scrollTo({ top: Math.max(0, top - outside.clientHeight / 3), behavior: smooth && !calm && Math.abs(top - outside.scrollTop) < 3000 ? 'smooth' : 'auto' });
            }
        },
        [rows, tops],
    );
    useImperativeHandle(ref, () => ({ show, end: () => { atEnd.current = true; box.current!.scrollTop = box.current!.scrollHeight; onAtEnd?.(true); } }), [show, onAtEnd]);

    // With Shift the browser would mark text from the last press to here, and the lines would not be picked.
    const hold = (event: MouseEvent) => {
        if (!onPick || !event.shiftKey || !picked) return;
        event.preventDefault();
        window.getSelection()?.removeAllRanges();
        box.current?.focus({ preventScroll: true });
    };
    const press = (event: MouseEvent, line: number) => {
        if (!onPick || !window.getSelection()?.isCollapsed) return;
        if (event.shiftKey && picked) onPick([Math.min(picked[0], line), Math.max(picked[1], line)]);
        else onPick(picked && picked[0] === line && picked[1] === line ? null : [line, line]);
    };
    const key = (event: KeyboardEvent) => {
        if ((event.ctrlKey || event.metaKey) && event.key === 'c' && picked && window.getSelection()?.isCollapsed) {
            event.preventDefault();
            onCopy?.();
        } else if (onPick && (event.key === 'ArrowDown' || event.key === 'ArrowUp') && rows.length) {
            event.preventDefault();
            const step = event.key === 'ArrowDown' ? 1 : -1;
            const at = picked ? rows.findIndex((row) => row.line >= (step > 0 ? picked[1] : picked[0])) : rowAt(view.top) - step;
            const line = rows[Math.min(rows.length - 1, Math.max(0, at + step))]!.line;
            onPick(event.shiftKey && picked ? [Math.min(picked[0], line), Math.max(picked[1], line)] : [line, line]);
            show(line);
        } else if (event.key === 'Escape' && picked) onPick?.(null);
        else if (event.key === 'Enter' && picked && onOpen) onOpen(picked[0]);
    };

    const search = useMemo(() => {
        const parts = [needle && escape(needle), marker?.source].filter(Boolean);
        return parts.length ? new RegExp(`(${parts.join('|')})`, 'gi') : null;
    }, [needle, marker]);
    const paint = (text: string): ReactNode => (!search ? text : text.split(search).map((part, n) => (n % 2 ? <mark key={n}>{part}</mark> : part)));

    return (
        <div ref={box} className={`logsx-lines ${className}`} data-wrap={wrap || undefined} dir='ltr' role='region' aria-label={label} tabIndex={0} onScroll={scrolled} onKeyDown={key}>
            <span className='logsx-ruler' aria-hidden>
                <span ref={ruler}>{'0'.repeat(100)}</span>
            </span>
            {before}
            <div ref={body} className='logsx-body' style={{ height: total }}>
                {rows.slice(first, last).map((row, n) => {
                    const index = first + n;
                    const style = { transform: `translateY(${tops[index]}px)` };
                    if (row.steps) {
                        return (
                            <button key={`s${row.line}`} type='button' className='logsx-steps' dir={locale.startsWith('ar') ? 'rtl' : undefined} style={style} data-row={index} onClick={() => onOpen?.(row.head)}>
                                <ChevronRight aria-hidden />
                                {t('steps', { count: row.steps })}
                            </button>
                        );
                    }
                    const [when, text] = time(lines[row.line]!);
                    const chosen = picked && row.line >= picked[0] && row.line <= picked[1];
                    return (
                        <div key={row.line} className='logsx-line' style={style} data-row={index} data-step={/^\s+at\s/.test(text) || undefined} data-mark={marks[row.line]} data-picked={chosen || undefined} data-current={current === row.line || undefined} onMouseDown={hold} onClick={(event) => press(event, row.line)}>
                            {times && when && <span className='logsx-time'>{paint(when)} </span>}
                            {paint(text) || ' '}
                            {row.opened && (
                                <button type='button' className='logsx-times' onClick={(event) => { event.stopPropagation(); onOpen?.(row.head); }}>
                                    {t('fold')}
                                </button>
                            )}
                            {row.times > 1 && (
                                <button type='button' className='logsx-times' title={t('times', { count: row.times })} aria-label={t('times', { count: row.times })} onClick={(event) => { event.stopPropagation(); onOpen?.(row.head); }}>
                                    {row.times}x
                                </button>
                            )}
                        </div>
                    );
                })}
            </div>
            {after}
        </div>
    );
}
