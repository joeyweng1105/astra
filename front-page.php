<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>維康美學牙醫診所 | WellCare Dental Clinic</title>
    <?php wp_head(); ?>
    <style>
        :root { --primary: #0d9488; --primary-dark: #0f766e; --bg-light: #f9fafb; }
        body { margin: 0; padding: 0; font-family: 'Segoe UI', 'Microsoft JhengHei', sans-serif; overflow-x: hidden; background: #fff; }
        html { scroll-behavior: smooth; }

        /* 1. 跑馬燈強制置頂 */
        .fixed-announcement { 
            background: var(--primary) !important; color: white !important; 
            height: 40px !important; line-height: 40px !important;
            position: fixed !important; top: 0 !important; left: 0 !important;
            width: 100% !important; z-index: 9999999 !important; overflow: hidden !important; 
        }
        .marquee-track { display: flex; animation: scroll 30s linear infinite; white-space: nowrap; }
        .marquee-track span { padding-right: 50px; font-weight: bold; }
        @keyframes scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        /* 2. 導覽列避開跑馬燈 */
        header#customHeader { 
            position: fixed !important; top: 40px !important; width: 100% !important; 
            background: rgba(255,255,255,0.98) !important; z-index: 999999 !important; 
            height: 70px !important; display: flex; align-items: center; border-bottom: 1px solid #eee;
        }
        .admin-bar .fixed-announcement { top: 32px !important; }
        .admin-bar header#customHeader { top: 72px !important; }

        .nav-container { max-width: 1200px; margin: 0 auto; width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 0 20px; }
        .nav-links a { margin-left: 25px; text-decoration: none; color: #334155; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: var(--primary); }

        /* 3. 各大區塊樣式 */
        section { padding: 100px 20px; }
        .hero { padding: 220px 0 120px; text-align: center; background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 100%); }
        .hero h1 { font-size: 3.5rem; color: var(--primary-dark); margin-bottom: 20px; }
        .btn-primary { background: var(--primary); color: white; padding: 15px 35px; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 15px rgba(13,148,136,0.3); }

        /* 門診表優化 */
        .table-responsive { overflow-x: auto; margin: 30px auto; max-width: 850px; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 5px; }
        .clinic-table { width: 100%; border-collapse: collapse; border: 2.5px solid #1e293b; table-layout: fixed; }
        .clinic-table th, .clinic-table td { border: 1.5px solid #1e293b; padding: 15px 5px; text-align: center; vertical-align: middle; font-weight: bold; }
        .diagonal { background: linear-gradient(to top right, transparent calc(50% - 1px), #1e293b 50%, transparent calc(50% + 1px)) !important; }
        .surgery-slot { background: #f1f5f9; writing-mode: vertical-lr; text-orientation: upright; letter-spacing: 5px; }
        .status-dot { font-size: 1.5rem; vertical-align: middle; }
        .status-dot-hollow { font-size: 1.7rem; font-weight: 900; vertical-align: middle; }

        /* 醫師團隊卡片 */
        .doctor-card { background: white; padding: 40px; border-radius: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .doc-img { width: 160px; height: 160px; border-radius: 50%; margin: 0 auto 20px; overflow: hidden; border: 5px solid #f0fdfa; }

        /* 強制覆蓋 Astra 容器限制 */
        #content, .ast-container { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    </style>
</head>
<body <?php body_class(); ?>>

<div class="fixed-announcement">
    <div class="marquee-track">
        <a href="#clinic-schedule" style="text-decoration: none; color: white; display: flex;">
            <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
            <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
            <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
            <span>【門診時間異動公告】2026 年起門診時間微調，點此查看詳情。</span>
        </a>
    </div>
</div>

<header id="customHeader">
    <div class="nav-container">
        <div style="color: var(--primary); font-size: 1.6rem; font-weight: bold;">維康牙醫</div>
        <nav class="nav-links">
            <a href="#services">醫療服務</a>
            <a href="#clinic-schedule">門診時刻</a>
            <a href="#doctors">醫師團隊</a>
            <a href="#contact-info">診所資訊</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <h1>綻放自信笑容，<br>從齒開始。</h1>
        <p style="font-size: 1.3rem; color: #475569; margin-bottom: 40px;">專業數位植牙、隱形矯正，為您打造完美齒列。</p>
        <a href="#contact-info" class="btn-primary">立即預約掛號</a>
    </section>

    <section id="services" style="text-align: center;">
        <h2 style="font-size: 2.5rem; color: var(--primary-dark);">醫療服務</h2>
        <div style="display: flex; justify-content: center; gap: 30px; margin-top: 50px; flex-wrap: wrap;">
             <div style="background: white; padding: 35px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); width: 280px;">
                <h3 style="color: var(--primary);">人工植牙</h3>
                <p style="color: #64748b;">數位精準定位，重建咬合功能。</p>
             </div>
             <div style="background: white; padding: 35px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); width: 280px;">
                <h3 style="color: var(--primary);">隱形矯正</h3>
                <p style="color: #64748b;">隱適美專業方案，美觀舒適。</p>
             </div>
        </div>
    </section>

    <section id="clinic-schedule" style="background: var(--bg-light); text-align: center;">
        <h2 style="font-size: 2.5rem; color: var(--primary-dark);">門診時刻表</h2>
        
        <div style="display: flex; justify-content: center; gap: 30px; margin: 30px 0; font-weight: bold; color: #334155;">
            <span><span class="status-dot">●</span> 正常看診</span>
            <span><span class="status-dot-hollow">○</span> 特定時段看診</span>
        </div>

        <div class="table-responsive">
            <table class="clinic-table">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="width: 18%;">時段</th>
                        <th>一</th><th>二</th><th>三</th><th>四</th><th>五</th><th>六</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-size: 0.85rem;">09:00 - 12:00</td>
                        <td class="diagonal"></td>
                        <td><span class="status-dot">●</span></td>
                        <td><span class="status-dot">●</span></td>
                        <td><span class="status-dot">●</span></td>
                        <td><span class="status-dot">●</span></td>
                        <td><span class="status-dot">●</span></td>
                    </tr>
                    <tr>
                        <td style="font-size: 0.85rem;">14:00 - 18:00</td>
                        <td><span class="status-dot-hollow">○</span></td>
                        <td rowspan="2" class="surgery-slot">手<br>術<br>時<br>段</td>
                        <td><span class="status-dot">●</span></td>
                        <td rowspan="2" class="surgery-slot">手<br>術<br>時<br>段</td>
                        <td><span class="status-dot">●</span></td>
                        <td class="diagonal"></td>
                    </tr>
                    <tr>
                        <td style="font-size: 0.85rem;">18:00 - 21:00</td>
                        <td><span class="status-dot">●</span></td>
                        <td class="diagonal"></td>
                        <td class="diagonal"></td>
                        <td class="diagonal"></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p style="color: #64748b; font-size: 0.9rem;">註：○ 週一下午門診為 14:00 - 17:00；手術時段不對外預約一般看診。</p>
    </section>

    <section id="doctors" style="text-align: center;">
        <h2 style="font-size: 2.5rem; color: var(--primary-dark); margin-bottom: 50px;">醫師團隊</h2>
        <div style="max-width: 1200px; margin: 0 auto;">
            <div class="doctor-card" style="max-width: 400px; margin: 0 auto;">
                <div class="doc-img">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=300&q=80" style="width:100%; height:100%; object-fit:cover;">
                </div>
                <h3 style="font-size: 1.5rem;">張維康 院長</h3>
                <p style="color: var(--primary); font-weight: 600;">美國植牙學會 (AAID) 專科醫師</p>
                <p style="color: #64748b; font-size: 0.95rem;">超過 20 年植牙經驗，致力於數位美學重建。</p>
            </div>
        </div>
    </section>

    <section id="contact-info" style="background: #f0fdfa;">
        <h2 style="text-align: center; font-size: 2.5rem; color: var(--primary-dark); margin-bottom: 50px;">診所資訊</h2>
        <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 40px;">
            <div style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary); margin-bottom: 15px;">交通位置</h3>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3614.7!2d121.5!3d25.0!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjXCsDAwJzAwLjAiTiAxMjHCsDMwJzAwLjAiRQ!5e0!3m2!1szh-TW!2stw!4v1" width="100%" height="350" style="border:0; border-radius:12px;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary); margin-bottom: 15px;">線上掛號預約</h3>
                <iframe src="https://calendar.google.com/calendar/appointments/schedules/AcZssZ0hIF8ig74E2UsJa101a4wTfkWJH-gdhAtguhFjzFLad-RKpvumR9fffhwNgEU5kYld1XU1jA8y?gv=true" style="border: 0; border-radius:12px;" width="100%" height="350" frameborder="0"></iframe>
            </div>
        </div>
    </section>
</main>

<footer style="background: #1e293b; color: white; padding: 50px 20px; text-align: center;">
    <p style="margin-bottom: 10px;">維康美學牙醫診所 | 專業、信任、美學</p>
    <p style="font-size: 0.85rem; opacity: 0.7;">© 2026 WellCare Dental Clinic. All rights reserved.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>