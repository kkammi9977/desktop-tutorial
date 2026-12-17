<?php

$html_file = ABSPATH . 'wakamatuya.html';

if ( file_exists( $html_file ) ) {
    readfile( $html_file );
    exit;
}