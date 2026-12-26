import { Button, Card, PanelLink, Spinner, useServerWebsocketEvent } from '@pterodactyl/sdk';
import { useEffect, useRef, useState } from 'react';
import { CONSOLE, seen, useCheck, why, type Finding } from './api';
import { useOpen } from './plans';
import { RepairDialog, RepairedList } from './Repairs';
import StateLine from './StateLine';
import { useWords } from './words';

interface Props {
    uuid: string;
    identifier: string;
    /** Empty: the newest log, its crash report and the console. */
    path: string | null;
    onGo: (path: string, at: number) => void;
    onShare?: () => void;
    onOwn: () => void;
}

/** What went wrong, in plain words, each with the line that proves it. */
export default function Problems({ uuid, identifier, path, onGo, onShare, onOwn }: Props) {
    const { t } = useWords();
    const { data, error, isPending, isFetching, refetch } = useCheck(uuid, path);
    const [all, setAll] = useState(false);
    const [repairing, setRepairing] = useState<Finding | null>(null);
    const asks = useOpen('helper', uuid) && !!data?.asks;
    // Started, running or ended: what stands here is about the run before. A moment later the log is written.
    const again = useRef<number | undefined>(undefined);
    const known = useRef<string | null>(null);
    useServerWebsocketEvent('status', (status) => {
        const before = known.current;
        known.current = status;
        if (path !== null || before === null || before === status) return;
        window.clearTimeout(again.current);
        again.current = window.setTimeout(() => void refetch(), 2500);
    });
    useEffect(() => () => window.clearTimeout(again.current), []);
    // The one that matters most stays open. The log below needs the room.
    const few = data && !all ? data.found.slice(0, 1) : (data?.found ?? []);
    const looked = (data?.looked ?? []).map((one) => (one.path === CONSOLE ? t('console') : seen(one.path)));

    return (
        <Card className='logsx-problems'>
            <div className='logsx-problems-head'>
                <h2>{t('wrong')}</h2>
                <div className='logsx-problems-buttons'>
                    <Button.Text size='small' onClick={onOwn}>
                        {t('own')}
                    </Button.Text>
                    <Button.Text size='small' isLoading={isFetching && !isPending} onClick={() => void refetch()}>
                        {t('check_again')}
                    </Button.Text>
                </div>
            </div>
            {data?.state && <StateLine state={data.state} />}
            {isPending ? (
                <div className='logsx-checking'>
                    <Spinner size='small' />
                    <p>{t('checking')}</p>
                </div>
            ) : error ? (
                <p role='alert'>{why(error)}</p>
            ) : data.found.length ? (
                <>
                    <ol className='logsx-findings'>
                        {few.map((one) => (
                            <Problem key={`${one.id}${one.title}`} one={one} identifier={identifier} asks={asks} onGo={onGo} onRepair={() => setRepairing(one)} />
                        ))}
                    </ol>
                </>
            ) : (
                <div className='logsx-nothing'>
                    <p>{!data.looked.length ? t('nothing_read') : data.errors.length ? t('unknown') : t('all_fine')}</p>
                    {data.errors.length > 0 && (
                        <ul>
                            {data.errors.map((one) => (
                                <li key={`${one.path}${one.at}`}>
                                    <button type='button' className='logsx-proof' dir='ltr' onClick={() => onGo(one.path, one.at)}>
                                        {one.line}
                                    </button>
                                </li>
                            ))}
                        </ul>
                    )}
                    {data.errors.length > 0 && (
                        <p className='logsx-next'>
                            {t('next_steps')}{' '}
                            {onShare && (
                                <button type='button' className='logsx-link' onClick={onShare}>
                                    {t('next_share')}
                                </button>
                            )}
                        </p>
                    )}
                </div>
            )}
            {data && (data.slow.length > 0 || data.early) && (
                <p className='logsx-looked'>
                    {data.early && `${t('check_early')} `}
                    {data.slow.length > 0 && (
                        <>
                            {t('rules_left_out')} <bdi>{data.slow.join(', ')}</bdi>
                        </>
                    )}
                </p>
            )}
            <div className='logsx-problems-foot'>
                {data && data.found.length > few.length && (
                    <Button.Text size='small' className='logsx-rest' aria-expanded={false} onClick={() => setAll(true)}>
                        {t('more_problems', { count: data.found.length - few.length })}
                    </Button.Text>
                )}
                {looked.length > 0 && (
                    <p className='logsx-looked'>
                        {t('looked')}{' '}
                        {looked.map((one, n) => (
                            <span key={one}>
                                {n > 0 && ', '}
                                <bdi>{one}</bdi>
                            </span>
                        ))}
                        {data?.looked.some((one) => !one.whole && one.path !== CONSOLE) && ` ${t('looked_part')}`}
                    </p>
                )}
            </div>
            {data?.repaired && <RepairedList uuid={uuid} all={data.repaired} />}
            {repairing?.repairs?.length ? <RepairDialog uuid={uuid} title={repairing.title} plans={repairing.repairs} running={data?.state ? !data.state.word.startsWith('off') : false} onClose={() => setRepairing(null)} /> : null}
        </Card>
    );
}

function Problem({ one, identifier, asks, onGo, onRepair }: { one: Finding; identifier: string; asks: boolean; onGo: Props['onGo']; onRepair: () => void }) {
    const { t } = useWords();
    return (
        <li className='logsx-finding logsx-rise' data-level={one.level}>
            <h3>
                <span className='logsx-dot' data-level={one.level} role='img' aria-label={t(`level_${one.level}`)} />
                {one.title}
            </h3>
            <p>{one.do}</p>
            <button type='button' className='logsx-proof' dir='ltr' aria-label={`${t('show_line')}: ${one.line}`} title={t('show_line')} onClick={() => onGo(one.path, one.at)}>
                {one.line}
                {one.cause && <span>{one.cause}</span>}
            </button>
            {(!!one.repairs?.length || asks || one.id === 'eula') && (
                <div className='logsx-finding-foot'>
                    {!!one.repairs?.length && (
                        <Button size='small' className='logsx-foot-button' onClick={onRepair}>
                            {t('repair')}
                        </Button>
                    )}
                    {one.id === 'eula' && (
                        <a className='logsx-link' href='https://aka.ms/MinecraftEULA' target='_blank' rel='noreferrer noopener'>
                            {t('read_licence')}
                        </a>
                    )}
                    {asks && (
                        <PanelLink className='logsx-link' destination={{ extension: 'helper', screen: 'main', params: { id: identifier }, search: { logs: one.id } }}>
                            {t('ask_helper')}
                        </PanelLink>
                    )}
                </div>
            )}
            {one.times > 1 && <p className='logsx-often'>{t('often', { count: one.times })}</p>}
        </li>
    );
}
