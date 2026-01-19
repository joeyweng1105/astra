<?php
/**
 * Astra Child Theme functions and definitions
 */

/* 1. 插入跑馬燈 HTML 結構 */
add_action('astra_body_top', 'wellcare_marquee_announcement');
function wellcare_marquee_announcement() {
    ?>
    <div class="announcement-bar">
        <div class="marquee-track">
            <a href="#clinic-schedule">
                <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
                <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
                <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
                <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
            </a>
        </div>
    </div>
    <?php
}

/* 2. 注入所有必要的 CSS (包含原本在 OnePress 的樣式) */
add_action('wp_head', 'wellcare_integrated_styles');
function wellcare_integrated_styles() {
    ?>
    <style>
        :root { --primary: #0d9488; --primary-dark: #0f766e; }
        
        /* 跑馬燈核心樣式 */
        .announcement-bar { 
            background: var(--primary) !important; 
            color: white !important; 
            height: 40px !important;
            line-height: 40px !important;
            position: fixed !important; 
            top: 0 !important; 
            left: 0 !important;
            width: 100% !important; 
            z-index: 1000000 !important; 
            overflow: hidden !important; 
        }
        .marquee-track { display: flex; animation: scroll 30s linear infinite; white-space: nowrap; }
        .marquee-track a { color: white !important; text-decoration: none !important; font-weight: bold; }
        .marquee-track span { padding-right: 50px; }
        @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* 修正 WordPress 管理列遮擋 */
        .admin-bar .announcement-bar { top: 32px !important; }
        @media screen and (max-width: 782px) {
            .admin-bar .announcement-bar { top: 46px !important; }
        }

        /* 重點：強制將 Astra 的 Header 下移，避開跑馬燈 */
        .ast-site-header { 
            margin-top: 40px !important; 
        }
        .admin-bar .ast-site-header { 
            margin-top: 40px !important; 
        }

        /* 門診表格方案 B 專用 CSS */
        .table-responsive { overflow-x: auto; margin: 40px auto; max-width: 800px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .clinic-table { width: 100%; border-collapse: collapse; background: #eef2f3; color: #1e293b; border: 2px solid #1e293b; }
        .clinic-table th, .clinic-table td { border: 1px solid #1e293b; padding: 12px 8px; text-align: center; vertical-align: middle; font-weight: bold; }
        .diagonal { background: linear-gradient(to top right, transparent calc(50% - 1px), #1e293b 50%, transparent calc(50% + 1px)) !important; }
        .surgery-slot { background: #cbd5e1; writing-mode: vertical-lr; text-orientation: upright; padding: 20px 0; }
        .status-dot { font-size: 1.8rem; }
    </style>
    <?php
}