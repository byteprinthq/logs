import { useState } from 'react';
import { seen, type State } from './api';
import { exactly, when } from './when';
import { useWords } from './words';

const DOT: Record<string, string> = { runs: 'on', runs_but: 'problem', starting: 'hint', starting_but: 'problem', stopping: 'hint', off_reason: 'stop', off_crash: 'stop', off: 'off', unknown: 'off' };

/** How the server is, in one sentence. What it rests on, and what nobody knows, opens below. */
export default function StateLine({ state }: { state: State }) {
    const { t, locale } = useWords();
    const [open, setOpen] = useState(false);
    const dot = DOT[state.word] ?? 'off';
    const said = (one: State['seen'][number]) => {
        const about = one.at ? when(one.at, locale) : '';
        if (one.word === 'errors') return one.value ? t('seen_errors', { count: Number(one.value) }) : t('seen_errors_none');
        if (one.word === 'log') return t('seen_log', { file: seen(String(one.value)), when: about });
        if (one.word === 'crash') return t('seen_crash', { file: seen(String(one.value)), when: about });
        if (one.word === 'exit') return t('seen_exit', { code: String(one.value) });
        return one.word === 'ready' ? t('seen_ready') : t('seen_console');
    };

    return (
        <div className='logsx-state'>
            <p className='logsx-state-line' role='status'>
                <strong>
                    <span className='logsx-dot' data-on={dot === 'on' || undefined} data-level={dot} aria-hidden />
                    {t(`state_${state.word}`)}
                </strong>
                {state.since && <span title={exactly(state.since, locale)}>{t('state_started', { when: when(state.since, locale) })}</span>}
                <button type='button' className='logsx-link' aria-expanded={open} onClick={() => setOpen(!open)}>
                    {t('state_why')}
                </button>
            </p>
            {open && (
                <div className='logsx-state-why logsx-rise'>
                    {state.seen.length > 0 && (
                        <div>
                            <h3>{t('state_seen')}</h3>
                            <ul>
                                {state.seen.map((one) => (
                                    <li key={one.word} title={one.at ? exactly(one.at, locale) : undefined}>
                                        {said(one)}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    )}
                    {state.missing.length > 0 && (
                        <div>
                            <h3>{t('state_missing')}</h3>
                            <ul>
                                {state.missing.map((one) => (
                                    <li key={one}>{t(`missing_${one}`)}</li>
                                ))}
                            </ul>
                        </div>
                    )}
                </div>
            )}
        </div>
    );
}
