/** The rules as the console page has them: id, words of which a line has to hold one, and the pattern that proves it. */
export interface Signs {
    starts: string[];
    /** How a line looks in which a player speaks. */
    said: string[];
    rules: [id: string, has: string[], match: string][];
}

const plain = (words: string[]) => new RegExp(words.map((word) => word.replace(/[\\^$.*+?()[\]{}|]/g, '\\$&')).join('|'));
const COLOURS = /\u001b\[[0-9;?]*[A-Za-z]/g;
/** What Wings writes when a program ends by itself. */
const BROKE = /^\[[^[\]]{1,80} Daemon\]: .*Detected server process in a crashed state!/;
/** Nobody reads longer lines for a sign, and a pattern must not hold the page. */
const LONGEST = 2000;

/**
 * Listens to the lines of the console and says when one of them is a sign of a fault that was not seen before in this run. It asks nobody and draws nothing.
 * `own` are words of the rules the owner of the panel wrote; their patterns stay on the server.
 */
export function watcher(signs: Signs, own: string[] = []) {
    const starts = plain(signs.starts);
    const said = new RegExp(signs.said.join('|'));
    const some = plain([...signs.rules.flatMap(([, has]) => has), ...own, 'crashed state!']);
    const mine = own.length ? plain(own) : null;
    // A pattern is made when one of its words comes, most never do.
    const made = new Map<string, RegExp>();
    let seen = new Set<string>();

    const fits = (line: string): string | null => {
        if (!some.test(line)) return null;
        if (BROKE.test(line)) return 'broke';
        for (const [id, has, match] of signs.rules) {
            if (seen.has(id) || !has.some((word) => line.includes(word))) continue;
            const pattern = made.get(id) ?? new RegExp(match);
            made.set(id, pattern);
            if (pattern.test(line)) return id;
        }
        const word = mine?.exec(line)?.[0];
        return word ? `own ${word}` : null;
    };

    return {
        /** 'start': a new run began, what was before is over. 'sign': something to ask about. */
        line(given: string): 'start' | 'sign' | null {
            const line = given.slice(0, LONGEST).replace(COLOURS, '');
            if (starts.test(line)) {
                if (said.test(line)) return null;
                seen = new Set();
                return 'start';
            }
            const id = fits(line);
            if (id === null || seen.has(id) || said.test(line)) return null;
            seen.add(id);
            return 'sign';
        },
        fresh() {
            seen = new Set();
        },
    };
}
