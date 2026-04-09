<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles Logic.
 */
class SRT_Core {

	/**
	 * Calculate reading time.
	 *
	 * @param  string $content Post content.
	 * @return int Reading time in minutes.
	 */
	public static function get_reading_time( $content ) {

		// Remove shortcodes like [gallery].
		$content = strip_shortcodes( $content );

		// Remove HTML.
		$clean = wp_strip_all_tags( $content );

		// Default word count (works for English).
		$word_count = str_word_count( $clean );

		// Fallback for non-Latin languages (Bangla, Arabic etc.).
		if ( $word_count === 0 ) {
			$word_count = count( preg_split( '/\s+/u', $clean, -1, PREG_SPLIT_NO_EMPTY ) );
		}

		// Allow developers to modify word count.
		$word_count = apply_filters( 'srt_word_count', $word_count, $content );

		// Get WPM from settings.
		$wpm = absint( get_option( 'srt_wpm', 200 ) );
		if ( $wpm <= 0 ) {
			$wpm = 200;
		}

		// Calculate time.
		$reading_time = ceil( $word_count / $wpm );

		// Ensure minimum 1 minute.
		$reading_time = max( 1, $reading_time );

		// Allow modification of final time.
		return apply_filters( 'srt_reading_time_output', $reading_time, $word_count );
	}
}