/** What the server sends: some lines of a file and where they stand in it. Numbers are bytes in the file. */
export interface Part {
    from: number;
    to: number;
    /** Empty for a packed file that was not read to its end. */
    size: number | null;
    lines: string[];
    sizes: number[];
    /** One letter per line: e error, w warning, i information, d for developers, s step of a trace, c cause, n nothing said. */
    marks: string;
    /** The last line has no end yet. */
    open: boolean;
    afresh: boolean;
    limit: boolean;
    broken: boolean;
}
export interface Row {
    /** Number of the line in the part. */
    line: number;
    /** 0: a line. Else so many steps of a trace are folded here. */
    steps: number;
    /** How often this came one after the other. */
    times: number;
    /** The line this belongs to: the one above a trace. */
    head: number;
    /** Somebody opened what was folded here, and can fold it again. */
    opened?: boolean;
}

/** The browser never holds more than this of a file. */
export const MOST_BYTES = 8 * 1024 * 1024;
export const MOST_LINES = 120_000;

const TIME = /^\[?((?:\d{4}-\d{2}-\d{2}[T ])?\d{2}:\d{2}:\d{2}(?:[.,]\d+)?Z?|\d{2}\w{3}\d{4} \d{2}:\d{2}:\d{2}(?:[.,]\d+)?)(?:\]:?\s*|\s+(?=\S)|(?= \w+\]))|^L (\d\d\/\d\d\/\d{4} - \d\d:\d\d:\d\d): /;

/** The time at the start of a line and the rest. "[12:00:01 INFO]: x" becomes "12:00:01" and "[INFO]: x". */
export function time(line: string): [string, string] {
    const found = TIME.exec(line);
    if (!found) return ['', line];
    const rest = line.slice(found[0].length);
    return [found[1] ?? found[2] ?? '', line[0] === '[' && !found[0].includes(']') ? `[${rest.trimStart()}` : rest];
}

/** Where each line begins, and as the last number where the part ends. */
export function places(part: Part): Float64Array {
    const all = new Float64Array(part.sizes.length + 1);
    all[0] = part.from;
    for (let n = 0; n < part.sizes.length; n++) all[n + 1] = all[n]! + part.sizes[n]!;
    return all;
}

/** The line a place in the file belongs to, or -1. */
export function lineAt(all: Float64Array, at: number): number {
    if (all.length < 2 || at < all[0]! || at >= all[all.length - 1]!) return -1;
    let low = 0;
    let high = all.length - 2;
    while (low < high) {
        const middle = (low + high + 1) >> 1;
        if (all[middle]! <= at) low = middle;
        else high = middle - 1;
    }
    return low;
}

/** Puts a part in front of or behind another one, and lets go of the far end when it gets too much. */
export function join(first: Part, second: Part, keep: 'first' | 'second'): Part {
    // An open last line comes again as a whole.
    const cut = first.open && second.from < first.to ? 1 : 0;
    const sizes = cut ? first.sizes.slice(0, -cut) : first.sizes;
    const whole: Part = {
        ...second,
        from: first.from,
        size: second.size ?? first.size,
        lines: [...(cut ? first.lines.slice(0, -cut) : first.lines), ...second.lines],
        sizes: [...sizes, ...second.sizes],
        marks: (cut ? first.marks.slice(0, -cut) : first.marks) + second.marks,
        limit: first.limit || second.limit,
        broken: first.broken || second.broken,
    };
    let bytes = whole.to - whole.from;
    let gone = 0;
    const count = whole.lines.length;
    while (count - gone > MOST_LINES || (bytes > MOST_BYTES && count - gone > 1)) {
        bytes -= whole.sizes[keep === 'second' ? gone : count - 1 - gone]!;
        gone++;
    }
    if (!gone) return whole;
    const [start, end] = keep === 'second' ? [gone, count] : [0, count - gone];
    return {
        ...whole,
        from: keep === 'second' ? whole.to - bytes : whole.from,
        to: keep === 'second' ? whole.to : whole.from + bytes,
        open: keep === 'second' && whole.open,
        lines: whole.lines.slice(start, end),
        sizes: whole.sizes.slice(start, end),
        marks: whole.marks.slice(start, end),
    };
}

export interface Fold {
    onlyProblems: boolean;
    /** Lines whose surroundings stay open: a hit, or a fold somebody opened. */
    open: (line: number) => boolean;
    /** Heads somebody opened by hand. */
    opened?: (head: number) => boolean;
}

/**
 * Lines as they are shown. A line and the trace below it belong together: they are left out together, and when the
 * same thing comes again and again it stands there once, with a number.
 */
export function fold({ lines, marks }: Pick<Part, 'lines' | 'marks'>, { onlyProblems, open, opened }: Fold): Row[] {
    const rows: Row[] = [];
    let last = '';
    let lastRow: Row | null = null;
    for (let start = 0; start < lines.length; ) {
        let end = start + 1;
        while (end < lines.length && (marks[end] === 's' || marks[end] === 'c')) end++;
        const bad = 'ewcs'.includes(marks[start]!) || end > start + 1;
        if (onlyProblems && !bad) {
            start = end;
            continue;
        }
        const byHand = opened?.(start) ?? false;
        let isOpen = byHand;
        for (let n = start; n < end && !isOpen; n++) isOpen = open(n);
        const text = time(lines[start]!)[1] + (end > start + 1 ? `\n${lines.slice(start + 1, end).join('\n')}` : '');
        if (lastRow && text === last && text !== '' && !isOpen) {
            lastRow.times++;
            start = end;
            continue;
        }
        const first: Row = { line: start, steps: 0, times: 1, head: start, ...(byHand && { opened: true }) };
        for (let n = start; n < end; ) {
            let steps = n;
            while (steps < end && marks[steps] === 's') steps++;
            if (steps - n > 2 && !isOpen) {
                // The first step says where it happened, that one stays.
                rows.push(n === start ? first : { line: n, steps: 0, times: 1, head: start }, { line: n + 1, steps: steps - n - 1, times: 1, head: start });
                n = steps;
            } else {
                rows.push(n === start ? first : { line: n, steps: 0, times: 1, head: start });
                n++;
            }
        }
        last = text;
        // Opened: what repeats it stays open below it, too.
        lastRow = isOpen ? null : first;
        start = end;
    }
    return rows;
}

/** Lines that hold the text, capital letters do not matter. */
export function hits(lines: readonly string[], text: string): number[] {
    const wanted = text.toLowerCase();
    const all: number[] = [];
    if (wanted) lines.forEach((line, n) => line.toLowerCase().includes(wanted) && all.push(n));
    return all;
}
