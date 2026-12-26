import { Button, Dialog, http, toast, useServerPermission } from '@pterodactyl/sdk';
import { useState } from 'react';
import { address, refresh, seen, why, type Change, type Repair, type Repaired } from './api';
import { exactly, when } from './when';
import { useWords } from './words';
import { mark } from './mark';

type T = ReturnType<typeof useWords>['t'];

/** What a repair does, in one sentence. */
function does(one: Change, t: T): string {
    const [path, to, from, other] = [one.path, one.to, one.from, one.other].map((name) => seen(name ?? ''));
    if (one.kind === 'aside') return t('do_aside', { path, to });
    if (one.kind === 'image') return t('do_image', { other });
    if (one.kind === 'mode') return t('do_mode', { path, from, to });
    return t(`do_${one.what}`, { path });
}

/** Only the end of an image is worth reading, and the whole one is there on demand. */
function Before({ before, after }: { before: string; after: string }) {
    const { t } = useWords();
    return (
        <dl className='logsx-change' dir='ltr'>
            <div data-side='before'>
                <dt>{t('repair_before')}</dt>
                <dd>{before || ' '}</dd>
            </div>
            <div data-side='after'>
                <dt>{t('repair_after')}</dt>
                <dd>{after || ' '}</dd>
            </div>
        </dl>
    );
}

function What({ one }: { one: Change }) {
    const { t } = useWords();
    return (
        <>
            <p>{does(one, t)}</p>
            {one.kind === 'aside' && one.other && <p className='logsx-quiet'>{t('do_aside_stays', { other: seen(one.other) })}</p>}
            {one.kind === 'image' && <Before before={one.from ?? ''} after={one.to ?? ''} />}
            {one.lines.length > 0 && (
                <ol className='logsx-changes' dir='ltr'>
                    {one.lines.map((line) => (
                        <li key={line.line}>
                            <span className='logsx-change-line'>{line.line}</span>
                            <Before before={line.before} after={line.after} />
                        </li>
                    ))}
                </ol>
            )}
            {one.more > 0 && <p className='logsx-quiet'>{t('repair_more', { count: one.more })}</p>}
        </>
    );
}

/** One card: exactly what changes, then the press, then the start of the server. */
export function RepairDialog({ uuid, title, plans, running, onClose }: { uuid: string; title: string; plans: Repair[]; running: boolean; onClose: () => void }) {
    const { t } = useWords();
    const [picked, setPicked] = useState(0);
    const [busy, setBusy] = useState(false);
    const [error, setError] = useState<string | null>(null);
    const [done, setDone] = useState(false);
    const mayStart = useServerPermission(running ? 'control.restart' : 'control.start');
    const plan = plans[picked]!;

    const press = async () => {
        setBusy(true);
        setError(null);
        try {
            await http.post(`${address(uuid)}/repairs`, { key: plan.key }, { timeout: 60_000 });
            setDone(true);
        } catch (problem) {
            setError(why(problem));
        } finally {
            setBusy(false);
        }
    };
    const close = () => {
        // The list and the findings behind the card are only right again after that.
        if (done || error) void refresh(uuid);
        onClose();
    };
    const power = async () => {
        setBusy(true);
        try {
            await http.post(`/api/client/servers/${uuid}/power`, { signal: running ? 'restart' : 'start' });
            toast.success(t('power_sent'));
            close();
        } catch (problem) {
            setError(why(problem));
            setBusy(false);
        }
    };

    if (done) {
        return (
            <Dialog open onClose={close} title={t('repaired')} description={mayStart ? t('repaired_text') : t('repair_next')}>
                <div ref={mark} className='logsx-sharing logsx-rise'>
                    <p className='logsx-quiet'>{t('repair_can_back')}</p>
                    {error && <p role='alert'>{error}</p>}
                </div>
                <Dialog.Footer>
                    <Button.Text className='logsx-foot-button' onClick={close}>{t('close')}</Button.Text>
                    {mayStart && <Button className='logsx-foot-button' isLoading={busy} disabled={busy} onClick={() => void power()}>{t(running ? 'restart' : 'start')}</Button>}
                </Dialog.Footer>
            </Dialog>
        );
    }
    return (
        <Dialog open onClose={close} title={title} description={t('repair_about')} preventExternalClose={busy}>
            <div ref={mark} className='logsx-sharing logsx-repairing'>
                {plans.length > 1 && (
                    <fieldset className='logsx-pick'>
                        <legend>{t('repair_choose')}</legend>
                        {plans.map((one, n) => (
                            <label key={one.key} data-picked={n === picked || undefined}>
                                <input type='radio' name='logsx-repair' checked={n === picked} onChange={() => setPicked(n)} />
                                <bdi>{seen(one.path ?? '')}</bdi>
                            </label>
                        ))}
                    </fieldset>
                )}
                <What one={plan} />
                <p className='logsx-quiet'>
                    {t(plan.kind === 'text' ? 'repair_keeps' : 'repair_can_back')} {t('repair_next')}
                </p>
                {error && <p role='alert'>{error}</p>}
            </div>
            <Dialog.Footer>
                <Button.Text className='logsx-foot-button' disabled={busy} onClick={close}>{t('close')}</Button.Text>
                <Button className='logsx-foot-button' isLoading={busy} disabled={busy} onClick={() => void press()}>{t('repair_now')}</Button>
            </Dialog.Footer>
        </Dialog>
    );
}

/** What was repaired in the last 30 days, with the way back. */
export function RepairedList({ uuid, all }: { uuid: string; all: Repaired[] }) {
    const { t, locale } = useWords();
    const [sure, setSure] = useState<number | null>(null);
    const [busy, setBusy] = useState(false);
    if (!all.length) return null;
    const back = async (id: number) => {
        setBusy(true);
        try {
            await http.post(`${address(uuid)}/repairs/${id}/back`, {}, { timeout: 60_000 });
            toast.success(t('taken_back'));
        } catch (problem) {
            toast.error(why(problem));
        } finally {
            setBusy(false);
            setSure(null);
            void refresh(uuid);
        }
    };
    return (
        <section className='logsx-repaired' aria-label={t('repairs_list')}>
            <h3>{t('repairs_list')}</h3>
            <ul>
                {all.map((one) => (
                    <li key={one.id} data-state={one.state}>
                        <div>
                            <p>{does(one, t)}</p>
                            <p className='logsx-quiet' title={exactly(one.at, locale)}>
                                {one.by ? t('repair_by', { name: one.by, when: when(one.at, locale) }) : when(one.at, locale)}
                                {one.state === 'undone' && `. ${t('taken_back')}`}
                                {one.state === 'running' && `. ${t('repair_unsure')}`}
                            </p>
                        </div>
                        {one.back &&
                            (sure === one.id ? (
                                <div className='logsx-links-actions logsx-rise' role='group' aria-label={t('take_back')}>
                                    <p>{t('take_back_sure')}</p>
                                    <Button.Text size='small' autoFocus disabled={busy} onClick={() => setSure(null)}>{t('back')}</Button.Text>
                                    <Button size='small' isLoading={busy} disabled={busy} onClick={() => void back(one.id)}>{t('take_back')}</Button>
                                </div>
                            ) : (
                                <Button.Text size='small' onClick={() => setSure(one.id)}>{t('take_back')}</Button.Text>
                            ))}
                    </li>
                ))}
            </ul>
        </section>
    );
}
