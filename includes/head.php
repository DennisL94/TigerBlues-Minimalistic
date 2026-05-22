<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitles = [
    'index'  => 'Tiger Blues – Korean Fusion with Bite',
    'events' => 'Events – Tiger Blues',
    'team'   => 'Team – Tiger Blues',
    'faq'    => 'FAQ – Tiger Blues',
    'press'  => 'Press & Partners – Tiger Blues',
    'contact'=> 'Dining In & Contact – Tiger Blues',
];
$title = $pageTitles[$currentPage] ?? 'Tiger Blues';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'tiger': {
                            500: '#FF6B35',
                            600: '#E55A2B',
                        },
                        'blues': {
                            400: '#4A9EFF',
                        }
                    },
                    fontFamily: {
                'display': ['"Clash Display"', 'sans-serif'],
                'body': ['"Satoshi"', 'sans-serif'],
            },
                }
            }
        }
    </script>
    
    <!-- Fontshare: Clash Display + Satoshi -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@200,300,400,500,600,700,800&f[]=satoshi@300,400,500,700,900&display=swap" rel="stylesheet">

    <!-- GSAP + Barba.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@barba/core@2.9.7/dist/barba.umd.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Shared Styles -->
    <link rel="stylesheet" href="/tb-white/assets/style.css">
</head>