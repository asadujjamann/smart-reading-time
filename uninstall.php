<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'srt_wpm' );
delete_option( 'srt_position' );
delete_option( 'srt_label' );
delete_option( 'srt_format' );
delete_option( 'srt_enable' );
