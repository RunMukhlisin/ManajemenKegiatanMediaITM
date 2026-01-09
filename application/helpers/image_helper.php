<?php
// Buat placeholder image
$width = 300;
$height = 300;

// Create image
$image = imagecreate($width, $height);

// Colors
$bg_color = imagecolorallocate($image, 204, 204, 204); // #cccccc
$text_color = imagecolorallocate($image, 102, 102, 102); // #666666

// Add text
$text = "No Image";
$font_size = 5;
$text_width = imagefontwidth($font_size) * strlen($text);
$text_height = imagefontheight($font_size);
$x = ($width - $text_width) / 2;
$y = ($height - $text_height) / 2;

imagestring($image, $font_size, $x, $y, $text, $text_color);

// Save
$path = 'assets/images/no-image.jpg';
if (!is_dir('assets/images')) {
    mkdir('assets/images', 0777, true);
}

imagejpeg($image, $path, 90);
// imagedestroy($image);

echo "Placeholder created at: $path";