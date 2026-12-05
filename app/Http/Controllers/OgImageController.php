<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Post;
use Illuminate\Http\Response;

/**
 * Generates 1200x630 editorial Open Graph PNG cards for listings and dispatches.
 */
class OgImageController extends Controller
{
    public function listing(Listing $listing): Response
    {
        if ($listing->status !== 'published') {
            abort(404);
        }

        $kicker = strtoupper($listing->category?->name ?? $listing->listing_type).' · '.($listing->isPaid() ? 'INR '.number_format((float) $listing->price, 0) : 'FREE');
        $subtitle = $listing->tagline ?: 'Curated and verified by the TriqFlow editorial desk.';
        $meta = 'triqflow.com/p/'.$listing->slug.'  ·  Updated '.$listing->updated_at->format('M j, Y');

        return $this->renderCard($kicker, $listing->title, $subtitle, $meta);
    }

    public function post(Post $post): Response
    {
        if (! $post->isPublished() || ! $post->published_at) {
            abort(404);
        }

        $kicker = strtoupper($post->sectionLabel()).' · '.strtoupper($post->kindLabel()).' · '.$post->read_minutes.' MIN READ';
        $subtitle = $post->deck ?: 'Global AI intelligence & automation engineering from TriqFlow.';
        $meta = 'triqflow.com/'.$post->sectionSlug().'/'.$post->slug.'  ·  '.$post->published_at->format('M j, Y');

        return $this->renderCard($kicker, $post->title, $subtitle, $meta);
    }

    private function renderCard(string $kicker, string $title, string $subtitle, string $meta): Response
    {
        $width = 1200;
        $height = 630;
        $img = imagecreatetruecolor($width, $height);

        $paper = imagecolorallocate($img, 247, 243, 236);
        $paperDeep = imagecolorallocate($img, 239, 233, 222);
        $ink = imagecolorallocate($img, 23, 20, 18);
        $inkSoft = imagecolorallocate($img, 69, 63, 58);
        $muted = imagecolorallocate($img, 109, 102, 95);
        $accent = imagecolorallocate($img, 185, 60, 34);
        $rule = imagecolorallocate($img, 214, 205, 192);

        // Background + inner editorial frame
        imagefilledrectangle($img, 0, 0, $width, $height, $paper);
        imagefilledrectangle($img, 0, 0, $width, 14, $accent);
        imagefilledrectangle($img, 60, 500, $width - 60, 570, $paperDeep);
        imagerectangle($img, 40, 40, $width - 41, $height - 41, $rule);

        $font = $this->resolveFontPath();

        if ($font !== null) {
            // Masthead
            imagettftext($img, 20, 0, 72, 96, $ink, $font, 'TriqFlow.');
            imagettftext($img, 14, 0, 72, 152, $accent, $font, $kicker);

            // Wrapped title
            $titleLines = $this->wrapText($title, 34, 3);
            $y = 225;
            foreach ($titleLines as $line) {
                imagettftext($img, 36, 0, 72, $y, $ink, $font, $line);
                $y += 54;
            }

            // Wrapped subtitle
            $subLines = $this->wrapText($subtitle, 68, 2);
            $subY = max($y + 16, 400);
            foreach ($subLines as $line) {
                imagettftext($img, 18, 0, 72, $subY, $inkSoft, $font, $line);
                $subY += 30;
            }

            // Footer meta bar
            imagettftext($img, 14, 0, 80, 542, $muted, $font, $meta);
            imagettftext($img, 14, 0, $width - 310, 542, $ink, $font, 'Discover. Build. Automate.');
        } else {
            imagestring($img, 5, 72, 76, 'TriqFlow.', $ink);
            imagestring($img, 4, 72, 128, $kicker, $accent);

            $y = 190;
            foreach ($this->wrapText($title, 54, 3) as $line) {
                imagestring($img, 5, 72, $y, $line, $ink);
                $y += 28;
            }

            $subY = 340;
            foreach ($this->wrapText($subtitle, 78, 2) as $line) {
                imagestring($img, 4, 72, $subY, $line, $inkSoft);
                $subY += 24;
            }

            imagestring($img, 3, 80, 526, $meta, $muted);
        }

        ob_start();
        imagepng($img);
        $png = (string) ob_get_clean();
        imagedestroy($img);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    /**
     * @return list<string>
     */
    private function wrapText(string $text, int $maxChars, int $maxLines): array
    {
        $wrapped = wordwrap(trim(preg_replace('/\s+/', ' ', $text) ?? ''), $maxChars, "\n", true);
        $lines = explode("\n", $wrapped);

        if (count($lines) > $maxLines) {
            $lines = array_slice($lines, 0, $maxLines);
            $last = $lines[$maxLines - 1];
            $lines[$maxLines - 1] = mb_substr($last, 0, max(0, $maxChars - 3)).'...';
        }

        return $lines;
    }

    private function resolveFontPath(): ?string
    {
        $candidates = [
            storage_path('fonts/TriqFlow.ttf'),
            '/System/Library/Fonts/Supplemental/Georgia.ttf',
            '/System/Library/Fonts/Supplemental/Arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
        ];

        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }
}
