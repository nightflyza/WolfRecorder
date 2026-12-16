<?php

if (cfr('ARCHIVE')) {
    $archive = new Archive();

    //archive lookup by channel ID
    if (ubRouting::checkGet($archive::ROUTE_VIEW)) {
        $channelId = ubRouting::get($archive::ROUTE_VIEW, 'gigasafe');
        $acl = new ACL();
        if ($acl->isMyChannel($channelId)) {
            $channelName = $archive->getCameraComment($channelId);
            show_window(__('View') . ': ' . $channelName, $archive->renderLookup($channelId));
        } else {
            log_register('ARCHIVE FAIL CHANNEL `'.$channelId.'` ACCESS VIOLATION');
            show_error(__('Access denied'));
        }
    }

    //cameras list
    if (!ubRouting::checkGet($archive::ROUTE_VIEW)) {
        show_window(__('Video from cameras'), $archive->renderCamerasList());
        wr_Stats();
    }
} else {
    show_error(__('Access denied'));
}
