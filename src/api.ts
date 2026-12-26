import { http, httpErrorToHuman, queryClient } from '@pterodactyl/sdk';
import { useQuery } from '@tanstack/react-query';
import type { Part } from './log';

export interface LogFile {
    path: string;
    size: number;
    at: string;
    kind: 'log' | 'crash';
}
export interface About {
    files: LogFile[];
    console: boolean;
    share: { days: number; mclogs: boolean; most: number; open: number; waiting: number } | null;
}
export interface Finding {
    id: string;
    level: 'stop' | 'problem' | 'hint';
    title: string;
    do: string;
    path: string;
    at: number;
    line: string;
    cause: string | null;
    times: number;
    repairs?: Repair[];
}
/** What a repair changes. `kind`: aside (a file gets another name), image, mode (permissions), text (lines of a file, `what` says which mend). */
export interface Change {
    kind: 'aside' | 'image' | 'mode' | 'text';
    what: string | null;
    path: string | null;
    from: string | null;
    to: string | null;
    other: string | null;
    lines: { line: number; before: string; after: string }[];
    more: number;
}
/** One that can be pressed. The key is sealed by the panel: exactly this, by this person, within the hour. */
export interface Repair extends Change {
    key: string;
}
/** One that was pressed. */
export interface Repaired extends Change {
    id: number;
    state: 'running' | 'done' | 'undone';
    at: string;
    by: string | null;
    back: boolean;
}
export interface State {
    word: string;
    since: string | null;
    seen: { word: string; value?: string | number; at?: string }[];
    missing: string[];
}
export interface Check {
    /** Only where nothing was given: the newest log and what belongs to it. */
    state?: State;
    repaired?: Repaired[];
    /** Whether the Helper is there, takes findings with it, and this person may ask it. */
    asks?: boolean;
    found: Finding[];
    errors: { path: string; at: number; line: string }[];
    looked: { path: string; whole: boolean }[];
    /** Rules of the owner that took too long. */
    slow: string[];
    early: boolean;
}
export interface Hit {
    at: number;
    line: number;
    text: string;
    mark: string;
}
export interface Hits {
    hits: Hit[];
    found: number;
    early: boolean;
    cut: boolean;
}
export type Kind = 'address' | 'password' | 'token' | 'session' | 'email' | 'home' | 'word';
export interface Preview {
    id: number;
    text: string;
    counts: Partial<Record<Kind, number>>;
    lines: number;
    size: number;
    whole: boolean;
}
export interface Shared {
    id: number;
    path: string;
    lines: number;
    size: number;
    by: string | null;
    link: string;
    outside: boolean;
    /** There is no key for it at mclo.gs: nobody can take it back. */
    stays: boolean;
    at: string;
    until: string;
}

/** A name as it is shown: signs that turn the direction of the text are written out, so that no name looks like another one. */
export const seen = (name: string) =>
    name.replace(/[\u00ad\u061c\u200b\u200e\u200f\u2060\ufeff\u202a-\u202e\u2066-\u2069]/g, (sign) => `[U+${sign.charCodeAt(0).toString(16).toUpperCase().padStart(4, '0')}]`);

/** Not a file: what the console holds. */
export const CONSOLE = 'console';

export const address = (uuid: string) => `/api/client/servers/${uuid}/extensions/logs`;
const LONG = { timeout: 90_000 };

/** Over here, but still to be deleted at mclo.gs. */
export interface Open {
    id: number;
    path: string;
    server: string;
    by: string;
    link: string;
    reason: 'time' | 'withdrawn' | 'right' | 'server' | 'person' | null;
    since: string;
    tried: string | null;
    /** The panel no longer asks by itself. */
    left: boolean;
}

export const useAbout = (uuid: string) =>
    useQuery({
        queryKey: ['logs', uuid, 'about'],
        queryFn: async () => (await http.get<About>(address(uuid))).data,
        refetchInterval: 30_000,
    });

export const useCheck = (uuid: string, path: string | null) =>
    useQuery({
        queryKey: ['logs', uuid, 'check', path],
        queryFn: async ({ signal }) => (await http.get<Check>(`${address(uuid)}/check`, { params: { path: path ?? undefined }, signal, ...LONG })).data,
        retry: false,
        staleTime: 15_000,
    });

export const useShares = (uuid: string, on: boolean) =>
    useQuery({
        queryKey: ['logs', uuid, 'shares'],
        queryFn: async () => (await http.get<{ shares: Shared[]; open: Open[] }>(`${address(uuid)}/shares`)).data,
        enabled: on,
    });

export type Where = { from?: number; to?: number; at?: number; bytes?: number };

export const read = async (uuid: string, path: string, where: Where = {}, signal?: AbortSignal): Promise<Part> =>
    (await http.get<Part>(`${address(uuid)}/read`, { params: { path, ...where }, signal, ...LONG })).data;

export const find = async (uuid: string, path: string, question: { text: string } | { problems: 1 }, signal?: AbortSignal): Promise<Hits> =>
    (await http.get<Hits>(`${address(uuid)}/find`, { params: { path, ...question }, signal, ...LONG })).data;

export const refresh = (uuid: string) => queryClient.invalidateQueries({ queryKey: ['logs', uuid] });

/** Laravel puts a plain refusal in `message`, the panel in `errors`; both are for people. */
export function why(error: unknown): string {
    const message = (error as { response?: { data?: { message?: unknown } } } | null)?.response?.data?.message;
    return typeof message === 'string' && message ? message : httpErrorToHuman(error);
}

export const isAbort = (error: unknown): boolean => (error as { code?: string } | null)?.code === 'ERR_CANCELED';
