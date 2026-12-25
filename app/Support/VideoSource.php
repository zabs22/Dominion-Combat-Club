<?php

namespace App\Support;

/**
 * Turns a pasted video link into something a review card can play: an embedded
 * player (Instagram, TikTok, YouTube) or a direct file.
 */
class VideoSource
{
    private const PLAYERS = [
        '~instagram\.com/(?:[\w.]+/)?(reel|reels|p|tv)/([\w-]+)~i' => 'https://www.instagram.com/reel/%s/embed/',
        '~tiktok\.com/(?:@[\w.-]+/video|player/v1|embed(?:/v2)?)/(\d+)~i' => 'https://www.tiktok.com/player/v1/%s?autoplay=1&rel=0',
        '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/))([\w-]{11})~i' => 'https://www.youtube-nocookie.com/embed/%s?autoplay=1&playsinline=1&rel=0',
    ];

    /** Address of the embedded player, or null when the link is not a supported post. */
    public static function embed(?string $link): ?string
    {
        foreach (self::PLAYERS as $pattern => $player) {
            if (preg_match($pattern, (string) $link, $found)) {
                return sprintf($player, end($found));
            }
        }

        return null;
    }

    /** Address of a direct video file: a full URL, or a path in /public. */
    public static function file(?string $link): ?string
    {
        // Any other link to these sites (a short link, a profile) is a page, not a video
        if (preg_match('~(instagram|tiktok|youtube)\.com|youtu\.be|instagr\.am~i', (string) $link)) {
            return null;
        }

        return self::locate($link);
    }

    /** Full URLs pass through; local paths must exist. */
    public static function locate(?string $path): ?string
    {
        return preg_match('~^https?://~i', (string) $path) ? $path : Photo::url($path);
    }
}
