import { Button, Card, Spinner } from '@pterodactyl/sdk';
import { useState } from 'react';
import { CONSOLE, seen, useCheck, why, type Finding } from './api';
import { useWords } from './words';

interface Props {
    uuid: string;
    /** Empty: the newest log, its crash report and the console. */
    path: string | null;
    onGo: (path: string, at: number) => void;
    onShare?: () => void;
}

/** What went wrong, in plain words, each with the line that proves it. */
export default function Problems({ uuid, path, onGo, onShare }: Props) {
    const { t } = useWords();
    const { data, error, isPending, isFetching, refetch } = useCheck(uuid, path);
    const [all, setAll] = useState(false);
    // The one that matters most stays open. The log below needs the room.
    const few = data && !all ? data.found.slice(0, 1) : (data?.found ?? []);
    const looked = (data?.looked ?? []).map((one) => (one.path === CONSOLE ? t('console') : seen(one.path)));

    return (
        <Card className='logsx-problems'>
            <div className='logsx-problems-head'>
                <h2>{t('wrong')}</h2>
                <Button.Text size='small' isLoading={isFetching && !isPending} onClick={() => void refetch()}>
                    {t('check_again')}
                </Button.Text>
            </div>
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
                            <Problem key={`${one.id}${one.title}`} one={one} onGo={onGo} />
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
        </Card>
    );
}

function Problem({ one, onGo }: { one: Finding; onGo: Props['onGo'] }) {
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
            {one.times > 1 && <p className='logsx-often'>{t('often', { count: one.times })}</p>}
        </li>
    );
}
