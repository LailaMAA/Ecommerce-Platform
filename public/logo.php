<?php
/**
 * CuteShop Logo Generator - Version améliorée
 * Génère un logo SVG animé et dynamique
 */

function generateCuteShopLogo($width = 200, $height = 200, $animated = true) {
    $primaryPink = '#FF69B4';
    $softPink = '#FFB6C1';
    $pastelPurple = '#E6E6FA';
    $darkPink = '#C71585';
    $gold = '#FFD700';
    $white = '#FFFFFF';
    
    $svg = '<?xml version="1.0" encoding="UTF-8"?>';
    $svg .= '<svg width="' . $width . '" height="' . $height . '" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">';
    
    // Définitions (gradients, filtres, animations)
    $svg .= '<defs>';
    
    // Gradient principal
    $svg .= '<linearGradient id="pinkGradient" x1="0%" y1="0%" x2="100%" y2="100%">';
    $svg .= '<stop offset="0%" style="stop-color:' . $primaryPink . ';stop-opacity:1" />';
    $svg .= '<stop offset="50%" style="stop-color:' . $softPink . ';stop-opacity:1" />';
    $svg .= '<stop offset="100%" style="stop-color:' . $pastelPurple . ';stop-opacity:1" />';
    $svg .= '</linearGradient>';
    
    // Gradient pour le coeur
    $svg .= '<radialGradient id="heartGradient" cx="50%" cy="50%">';
    $svg .= '<stop offset="0%" style="stop-color:' . $white . ';stop-opacity:1" />';
    $svg .= '<stop offset="100%" style="stop-color:' . $softPink . ';stop-opacity:0.9" />';
    $svg .= '</radialGradient>';
    
    // Gradient doré pour les étoiles
    $svg .= '<radialGradient id="goldGradient" cx="50%" cy="50%">';
    $svg .= '<stop offset="0%" style="stop-color:#FFF;stop-opacity:1" />';
    $svg .= '<stop offset="50%" style="stop-color:' . $gold . ';stop-opacity:1" />';
    $svg .= '<stop offset="100%" style="stop-color:#FFB700;stop-opacity:1" />';
    $svg .= '</radialGradient>';
    
    // Ombre douce
    $svg .= '<filter id="softShadow" x="-50%" y="-50%" width="200%" height="200%">';
    $svg .= '<feGaussianBlur in="SourceAlpha" stdDeviation="4"/>';
    $svg .= '<feOffset dx="0" dy="3" result="offsetblur"/>';
    $svg .= '<feComponentTransfer><feFuncA type="linear" slope="0.25"/></feComponentTransfer>';
    $svg .= '<feMerge><feMergeNode/><feMergeNode in="SourceGraphic"/></feMerge>';
    $svg .= '</filter>';
    
    // Ombre brillante
    $svg .= '<filter id="glow">';
    $svg .= '<feGaussianBlur stdDeviation="2" result="coloredBlur"/>';
    $svg .= '<feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>';
    $svg .= '</filter>';
    
    if ($animated) {
        // Animation de pulsation pour le coeur
        $svg .= '<animateTransform id="heartbeat" attributeName="transform" attributeType="XML" ';
        $svg .= 'type="scale" values="1;1.1;1" dur="1.5s" repeatCount="indefinite" additive="sum"/>';
        
        // Animation de rotation pour les étoiles
        $svg .= '<animateTransform id="sparkle" attributeName="transform" attributeType="XML" ';
        $svg .= 'type="rotate" from="0 0 0" to="360 0 0" dur="3s" repeatCount="indefinite"/>';
        
        // Animation d'opacité scintillante
        $svg .= '<animate id="twinkle" attributeName="opacity" values="0.6;1;0.6" dur="2s" repeatCount="indefinite"/>';
    }
    
    $svg .= '</defs>';
    
    // Cercle de fond décoratif
    $svg .= '<circle cx="100" cy="100" r="90" fill="url(#pinkGradient)" opacity="0.15"/>';
    $svg .= '<circle cx="100" cy="100" r="85" fill="none" stroke="url(#pinkGradient)" stroke-width="2" opacity="0.3" stroke-dasharray="5,5"/>';
    
    // Groupe principal avec ombre
    $svg .= '<g filter="url(#softShadow)">';
    
    // Corps du sac (forme améliorée avec perspective)
    $svg .= '<path d="M 60 85 L 56 155 Q 56 168 68 170 L 132 170 Q 144 168 144 155 L 140 85 Z" ';
    $svg .= 'fill="url(#pinkGradient)" stroke="' . $white . '" stroke-width="3"/>';
    
    // Reflet sur le sac
    $svg .= '<path d="M 65 90 L 62 150 Q 62 158 70 160 L 80 160 Q 75 155 76 145 L 78 95 Z" ';
    $svg .= 'fill="' . $white . '" opacity="0.3"/>';
    
    // Poignée du sac (forme 3D)
    $svg .= '<path d="M 75 85 Q 75 58 100 55 Q 125 58 125 85" ';
    $svg .= 'fill="none" stroke="url(#pinkGradient)" stroke-width="5" stroke-linecap="round"/>';
    
    // Ombre intérieure de la poignée
    $svg .= '<path d="M 77 85 Q 77 62 100 60 Q 123 62 123 85" ';
    $svg .= 'fill="none" stroke="' . $darkPink . '" stroke-width="2" opacity="0.3" stroke-linecap="round"/>';
    
    // Détails décoratifs du sac
    $svg .= '<line x1="60" y1="95" x2="140" y2="95" stroke="' . $white . '" stroke-width="1" opacity="0.4"/>';
    $svg .= '<circle cx="130" cy="105" r="3" fill="' . $gold . '" opacity="0.8"/>';
    
    $svg .= '</g>';
    
    // Coeur central avec animation
    $svg .= '<g transform="translate(100, 115)" filter="url(#glow)">';
    if ($animated) {
        $svg .= '<animateTransform attributeName="transform" attributeType="XML" type="scale" ';
        $svg .= 'values="1;1.15;1" dur="1.5s" repeatCount="indefinite" additive="sum"/>';
    }
    
    $svg .= '<path d="M 0 -5 ';
    $svg .= 'C 0 -5 -12 -15 -20 -5 ';
    $svg .= 'C -28 5 -18 18 0 32 ';
    $svg .= 'C 18 18 28 5 20 -5 ';
    $svg .= 'C 12 -15 0 -5 0 -5 Z" ';
    $svg .= 'fill="url(#heartGradient)" stroke="' . $primaryPink . '" stroke-width="2"/>';
    
    // Mini coeur à l'intérieur
    $svg .= '<path d="M 0 -2 C 0 -2 -4 -6 -7 -2 C -10 2 -7 8 0 13 C 7 8 10 2 7 -2 C 4 -6 0 -2 0 -2 Z" ';
    $svg .= 'fill="' . $primaryPink . '" opacity="0.6"/>';
    
    $svg .= '</g>';
    
    // Étoiles décoratives avec animation
    $sparkles = [
        ['x' => 35, 'y' => 45, 'size' => 10, 'rotation' => 0],
        ['x' => 165, 'y' => 55, 'size' => 12, 'rotation' => 45],
        ['x' => 30, 'y' => 130, 'size' => 8, 'rotation' => 22],
        ['x' => 170, 'y' => 145, 'size' => 10, 'rotation' => 67],
        ['x' => 100, 'y' => 25, 'size' => 14, 'rotation' => 15]
    ];
    
    foreach ($sparkles as $i => $sparkle) {
        $svg .= '<g transform="translate(' . $sparkle['x'] . ',' . $sparkle['y'] . ') rotate(' . $sparkle['rotation'] . ')">';
        
        if ($animated) {
            $svg .= '<animateTransform attributeName="transform" attributeType="XML" type="rotate" ';
            $svg .= 'from="' . $sparkle['rotation'] . ' 0 0" to="' . ($sparkle['rotation'] + 360) . ' 0 0" ';
            $svg .= 'dur="' . (3 + $i * 0.5) . 's" repeatCount="indefinite"/>';
            
            $svg .= '<animate attributeName="opacity" values="0.5;1;0.5" dur="' . (1.5 + $i * 0.3) . 's" repeatCount="indefinite"/>';
        }
        
        $s = $sparkle['size'];
        // Étoile à 8 branches
        $svg .= '<polygon points="0,-' . $s . ' ' . ($s * 0.3) . ',-' . ($s * 0.3) . ' ';
        $svg .= $s . ',0 ' . ($s * 0.3) . ',' . ($s * 0.3) . ' ';
        $svg .= '0,' . $s . ' -' . ($s * 0.3) . ',' . ($s * 0.3) . ' ';
        $svg .= '-' . $s . ',0 -' . ($s * 0.3) . ',-' . ($s * 0.3) . '" ';
        $svg .= 'fill="url(#goldGradient)" stroke="' . $white . '" stroke-width="1"/>';
        
        $svg .= '</g>';
    }
    
    // Mini coeurs décoratifs
    $hearts = [
        ['x' => 50, 'y' => 75, 'size' => 6],
        ['x' => 150, 'y' => 95, 'size' => 7],
        ['x' => 45, 'y' => 160, 'size' => 5],
        ['x' => 155, 'y' => 175, 'size' => 6]
    ];
    
    foreach ($hearts as $j => $heart) {
        $s = $heart['size'];
        $svg .= '<g opacity="0.7">';
        
        if ($animated) {
            $svg .= '<animate attributeName="opacity" values="0.5;0.9;0.5" dur="' . (2 + $j * 0.4) . 's" repeatCount="indefinite"/>';
        }
        
        $svg .= '<path d="M ' . $heart['x'] . ' ' . ($heart['y'] + $s * 0.3) . ' ';
        $svg .= 'C ' . $heart['x'] . ' ' . ($heart['y'] + $s * 0.3) . ' ';
        $svg .= ($heart['x'] - $s * 0.5) . ' ' . ($heart['y'] - $s * 0.2) . ' ';
        $svg .= ($heart['x'] - $s) . ' ' . ($heart['y'] + $s * 0.3) . ' ';
        $svg .= 'C ' . ($heart['x'] - $s * 1.5) . ' ' . ($heart['y'] + $s * 0.8) . ' ';
        $svg .= ($heart['x'] - $s) . ' ' . ($heart['y'] + $s * 1.5) . ' ';
        $svg .= $heart['x'] . ' ' . ($heart['y'] + $s * 2.5) . ' ';
        $svg .= 'C ' . ($heart['x'] + $s) . ' ' . ($heart['y'] + $s * 1.5) . ' ';
        $svg .= ($heart['x'] + $s * 1.5) . ' ' . ($heart['y'] + $s * 0.8) . ' ';
        $svg .= ($heart['x'] + $s) . ' ' . ($heart['y'] + $s * 0.3) . ' ';
        $svg .= 'C ' . ($heart['x'] + $s * 0.5) . ' ' . ($heart['y'] - $s * 0.2) . ' ';
        $svg .= $heart['x'] . ' ' . ($heart['y'] + $s * 0.3) . ' ';
        $svg .= $heart['x'] . ' ' . ($heart['y'] + $s * 0.3) . ' Z" ';
        $svg .= 'fill="' . $primaryPink . '"/>';
        
        $svg .= '</g>';
    }
    
    $svg .= '</svg>';
    
    return $svg;
}

// Récupérer les paramètres
$width = isset($_GET['width']) ? intval($_GET['width']) : 200;
$height = isset($_GET['height']) ? intval($_GET['height']) : 200;
$animated = !isset($_GET['static']);

// Envoyer le header et le SVG
header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=86400'); // Cache 24h
echo generateCuteShopLogo($width, $height, $animated);
?>