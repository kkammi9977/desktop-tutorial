<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo bloginfo('name'); ?></title>
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css">
    <link rel="icon" href="<?php echo esc_url(get_theme_file_uri('img/common/favicon.ico')); ?>">
    
    
    <?php wp_head(); ?>
</head>

<body>
    <header>
        <div class="header-glass">
            <div class="container">
                <div class="logo">
                    <img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/img_logo01.webp')); ?>" alt="" width="120" >
                    <img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/korekaramo_gambappe_rgb.webp')); ?>" alt="がんばっぺ茨城" width="100">
                </div>   
                
                <div class="nav-wrapper">
                    <nav>
                        <ul class="nav-links">
                            <li><img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/txt_tel01.webp')); ?>" alt="今すぐお電話を！" width="200"></li>
                            <li><a href="/%e3%81%8a%e8%a6%8b%e7%a9%8d%e3%82%8a%e3%81%8a%e5%95%8f%e3%81%84%e5%90%88%e3%82%8f%e3%81%9b/"><img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/contact01.webp')); ?>" alt="お問い合わせ" class="contact"></a></li>
                            <li><a href="/%e6%b3%95%e4%ba%ba%e5%95%8f%e3%81%84%e5%90%88%e3%82%8f%e3%81%9b/"><img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/contact02.webp')); ?>" alt="法人用お問い合わせ"></a></li>
                        </ul>
                    </nav>
                    
                    <div class="hamburger" onclick="toggleMenu()">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
            
            <div class="mobile-menu">
                <ul>
                    <li><a href="/%e3%81%8a%e8%a6%8b%e7%a9%8d%e3%82%8a%e3%81%8a%e5%95%8f%e3%81%84%e5%90%88%e3%82%8f%e3%81%9b/">お問い合わせ</a></li>
                    <li><a href="/%e6%b3%95%e4%ba%ba%e5%95%8f%e3%81%84%e5%90%88%e3%82%8f%e3%81%9b/">法人用お問い合わせ</a></li>
                    <li><a href="/">ホーム</a></li>
                    <li><a href="/discount.html">割引サービス</a></li>
                    <li><a href="/benefit.html">ご成約特典</a></li>
                    <li><a href="/plan.html">お引越しプラン</a></li>
                    <li><a href="/option.html">オプションサービス</a></li>
                    <li><a href="/#bg_rpt01">お引越しの流れ</a></li>
                    <li><a href="/faq.html">よくある質問</a></li>
                    <li class="nav_item"><a href="/company.html">会社概要</a></li>
                    <li class="nav_item"><a href="/privacy.html">プライバシーポリシー</a></li>
                </ul>
            </div>
            
            <div class="container">
                <div class="nav-wrapper">
                    <nav>
                        <ul class="nav-links02">
                            <li><a  class="gnavi_list01" href="/"><img src="<?php echo esc_url(get_theme_file_uri('../wakamatuya/img/nav_global01.webp')); ?>" alt="ホーム"><p>ホーム</p></a></li>
                            <li><a href="/discount.html">割引サービス</a></li>
                            <li><a href="/benefit.html">ご成約特典</a></li>
                            <li><a href="/plan.html">お引越しプラン</a></li>
                            <li><a href="/option.html">オプションサービス</a></li>
                            <li><a href="/#bg_rpt01">お引越しの流れ</a></li>
                            <li><a href="/faq.html">よくある質問</a></li>
                            <li class="nav_item"><a href="/company.html">会社概要</a></li>
                            <li class="nav_item"><a href="/privacy.html">プライバシーポリシー</a></li>
                        </ul>
                    </nav>
                </div>    
            </div>
        </div>
    </header>
