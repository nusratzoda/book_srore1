<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BookSeeder extends Seeder
{
    /**
     * Рӯйхати китобҳои намунавӣ.
     * Шумо метавонед матн, нархҳо ва номи муаллифонро озодона тағйир диҳед.
     */
    protected array $books = [
        ['title' => 'Шоҳнома', 'author' => 'Абулқосим Фирдавсӣ', 'price' => 45],
        ['title' => 'Бӯстон', 'author' => 'Саъдии Шерозӣ', 'price' => 30],
        ['title' => 'Гулистон', 'author' => 'Саъдии Шерозӣ', 'price' => 28],
        ['title' => 'Маснавии Маънавӣ', 'author' => 'Ҷалолиддини Балхӣ (Румӣ)', 'price' => 50],
        ['title' => 'Одина', 'author' => 'Садриддин Айнӣ', 'price' => 25],
        ['title' => 'Дохунда', 'author' => 'Садриддин Айнӣ', 'price' => 27],
        ['title' => 'Ёддоштҳо', 'author' => 'Садриддин Айнӣ', 'price' => 35],
        ['title' => 'Марги судхӯр', 'author' => 'Садриддин Айнӣ', 'price' => 22],
        ['title' => 'Ҷинҳои Регистон', 'author' => 'Тимур Зулфиқоров', 'price' => 20],
        ['title' => 'Рӯдакӣ', 'author' => 'Мунзим', 'price' => 18],
        ['title' => 'Синдбоднома', 'author' => 'Ноаълум', 'price' => 15],
        ['title' => 'Хамса', 'author' => 'Абдураҳмони Ҷомӣ', 'price' => 40],
    ];

    protected array $descriptions = [
        'Асари безаволи адабиёти классикӣ, ки садсолаҳост хонандагонро мафтун месозад.',
        'Китобе пур аз ҳикмат, панду насиҳат ва тасвирҳои зебои ҳаёти инсонӣ.',
        'Намунаи барҷастаи насри классикии форсу тоҷик бо забони содда ва пурмаъно.',
        'Асари муосире, ки воқеиятҳои иҷтимоии замони худро ба риштаи тасвир мекашад.',
        'Достоне дар бораи муҳаббат, вафо ва мубориза барои адолат.',
    ];

    protected array $categories = [
        'Адабиёт', 'Омӯзиш', 'Барои кӯдакон', 'Рушди шахсӣ',
    ];

    public function run(): void
    {
        foreach ($this->books as $index => $bookData) {
            $number = $index + 1;
            $category = Category::firstOrCreate([
                'name' => $this->categories[$index % count($this->categories)],
            ]);

            $coverPath = $this->makeCover($number, $bookData['title']);
            $filePath = $this->makeDummyPdf($number, $bookData['title']);

            Book::updateOrCreate(
                ['title' => $bookData['title']],
                [
                    'author' => $bookData['author'],
                    'category_id' => $category->id,
                    'description' => $this->descriptions[$index % count($this->descriptions)],
                    'price' => $bookData['price'],
                    'cover_path' => $coverPath,
                    'file_path' => $filePath,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info(count($this->books).' китоб бо муваффақият илова карда шуд.');
    }

    /**
     * Сохтани сурати муқоваи содда (ранга + номи китоб) тавассути GD
     * ва нигоҳ доштани он дар диски "public".
     */
    protected function makeCover(int $number, string $title): string
    {
        $width = 400;
        $height = 550;

        $image = imagecreatetruecolor($width, $height);

        // Ранги тасодуфии оромона барои фарқ кардани китобҳо
        $colors = [
            [41, 98, 176], [176, 60, 60], [60, 140, 90],
            [150, 100, 190], [190, 130, 40], [70, 130, 150],
        ];
        [$r, $g, $b] = $colors[$number % count($colors)];

        $bg = imagecolorallocate($image, $r, $g, $b);
        $white = imagecolorallocate($image, 255, 255, 255);

        imagefilledrectangle($image, 0, 0, $width, $height, $bg);

        // Печ кардани матни сарлавҳа ба якчанд сатр
        $lines = $this->wrapText($title, 18);
        $lineHeight = 30;
        $startY = ($height / 2) - (count($lines) * $lineHeight / 2);

        foreach ($lines as $i => $line) {
            $font = 5; // ҳарфи вазнинтарини built-in GD
            $textWidth = imagefontwidth($font) * strlen($line);
            $x = (int) (($width - $textWidth) / 2);
            $y = (int) ($startY + $i * $lineHeight);
            imagestring($image, $font, $x, $y, $line, $white);
        }

        ob_start();
        imagepng($image);
        $contents = ob_get_clean();
        imagedestroy($image);

        $path = "covers/demo-book-{$number}.png";
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    /**
     * Тавлиди PDF-и хеле содда (танҳо матн) барои санҷиш.
     * Дар диски "local" нигоҳ дошта мешавад — то харид дастрас нест.
     */
    protected function makeDummyPdf(int $number, string $title): string
    {
        $safeTitle = str_replace([')', '('], '', $title);

        $pdfContent = "%PDF-1.4\n"
            ."1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
            ."2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Resources<</Font<</F1 4 0 R>>>>/Contents 5 0 R>>endobj\n"
            ."4 0 obj<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>endobj\n"
            ."5 0 obj<</Length 100>>stream\n"
            ."BT /F1 24 Tf 50 750 Td (Demo file: {$safeTitle}) Tj ET\n"
            ."BT /F1 14 Tf 50 700 Td (Ин файли озмоишист. Файли аслии PDF-ро дар админка иваз кунед.) Tj ET\n"
            ."endstream\nendobj\n"
            ."trailer<</Root 1 0 R>>\n";

        $path = "books/demo-book-{$number}.pdf";
        Storage::disk('local')->put($path, $pdfContent);

        return $path;
    }

    /**
     * Печ кардани матн ба якчанд сатр аз рӯи дарозии тахминӣ.
     */
    protected function wrapText(string $text, int $maxCharsPerLine): array
    {
        $words = explode(' ', $text);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $test = trim($current.' '.$word);
            if (strlen($test) > $maxCharsPerLine && $current !== '') {
                $lines[] = $current;
                $current = $word;
            } else {
                $current = $test;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }
}
