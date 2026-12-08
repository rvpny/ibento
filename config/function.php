<?php
/**
 * @param string $tanggal format Y-m-d
 * @param string $jam_mulai format H:i:s
 * @return bool
 */
function is_event_started($tanggal, $jam_mulai)
{
    $event_datetime = strtotime($tanggal . ' ' . $jam_mulai);
    $now = time();
    return $now >= $event_datetime;
}
