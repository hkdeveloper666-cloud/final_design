
<?php
// Unauthorized page - no session required
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>403 - Access Restricted | VAXORA</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Plus Jakarta Sans',sans-serif;
    min-height:100vh;
    color:#343b4b;
    overflow-x:hidden;
}

/* Main background */

.security-page{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:22px;
    position:relative;
    overflow:hidden;

    background:
    radial-gradient(circle at 10% 15%,#e8e5ff 0%,transparent 35%),
    radial-gradient(circle at 90% 85%,#cceeff 0%,transparent 38%),
    linear-gradient(135deg,#f8f8ff,#e8f5ff,#f0edff);
}

/* Background decoration */

.bg-circle{
    position:absolute;
    border-radius:50%;
    pointer-events:none;
    filter:blur(2px);
}

.circle-one{
    width:280px;
    height:280px;
    background:rgba(108,124,240,.10);
    top:-100px;
    left:-80px;
    animation:floatOne 9s ease-in-out infinite;
}

.circle-two{
    width:350px;
    height:350px;
    background:rgba(93,190,255,.12);
    bottom:-150px;
    right:-100px;
    animation:floatTwo 11s ease-in-out infinite;
}

@keyframes floatOne{
    50%{transform:translate(35px,30px);}
}

@keyframes floatTwo{
    50%{transform:translate(-35px,-25px);}
}

/* Small floating particles */

.particle{
    position:absolute;
    width:7px;
    height:7px;
    border-radius:50%;
    background:#8492f5;
    opacity:.45;
    animation:particleFloat 5s ease-in-out infinite;
    pointer-events:none;
}

.particle-one{
    top:20%;
    left:16%;
}

.particle-two{
    top:70%;
    left:12%;
    animation-delay:1s;
}

.particle-three{
    top:25%;
    right:15%;
    animation-delay:2s;
}

.particle-four{
    bottom:15%;
    right:20%;
    animation-delay:3s;
}

@keyframes particleFloat{
    50%{
        transform:translateY(-22px);
        opacity:.9;
    }
}

/* Main card */

.security-card{
    width:100%;
    max-width:690px;
    position:relative;
    z-index:2;
    padding:30px 42px 23px;
    text-align:center;

    border:1px solid rgba(255,255,255,.9);
    border-radius:27px;

    background:rgba(255,255,255,.72);

    backdrop-filter:blur(22px);
    -webkit-backdrop-filter:blur(22px);

    box-shadow:
    0 25px 70px rgba(100,115,180,.14),
    0 5px 20px rgba(100,115,180,.06);

    animation:cardAppear .8s ease;
}

@keyframes cardAppear{
    from{
        opacity:0;
        transform:translateY(30px) scale(.97);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

/* Logo */

.brand{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    margin-bottom:19px;
}

.brand-icon{
    width:37px;
    height:37px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    background:linear-gradient(135deg,#8295ff,#5273e8);
    box-shadow:0 5px 15px rgba(91,116,235,.22);
}

.brand-icon svg{
    width:25px;
    height:25px;
    stroke:white;
    fill:none;
    stroke-width:2;
    stroke-linecap:round;
    stroke-linejoin:round;
}

.brand-name{
    font-size:22px;
    font-weight:800;
    letter-spacing:2px;
    color:#303b56;
}

.brand-name span{
    color:#6878e9;
}

/* Badge */

.security-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 14px;
    border-radius:30px;

    color:#e15a67;
    background:#fff0f1;
    border:1px solid #ffdddd;

    font-size:9px;
    font-weight:800;
    letter-spacing:1.5px;
    margin-bottom:17px;
}

.status-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    background:#ed6674;
    box-shadow:0 0 10px rgba(237,102,116,.5);
    animation:blink 1.4s infinite;
}

@keyframes blink{
    50%{opacity:.25;}
}

/* Animated shield */

.scanner{
    width:128px;
    height:128px;
    margin:0 auto 10px;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
}

.scanner-ring{
    position:absolute;
    inset:0;
    border:1.5px solid rgba(108,124,240,.35);
    border-radius:50%;
    animation:ringPulse 3s ease-in-out infinite;
}

.scanner-ring::before{
    content:"";
    position:absolute;
    inset:10px;
    border:1px dashed rgba(108,124,240,.55);
    border-radius:50%;
    animation:rotateRing 15s linear infinite;
}

.scanner-ring::after{
    content:"";
    position:absolute;
    inset:22px;
    border:1px solid rgba(108,124,240,.15);
    border-radius:50%;
}

@keyframes ringPulse{
    50%{
        transform:scale(1.09);
        opacity:.55;
    }
}

@keyframes rotateRing{
    to{transform:rotate(360deg);}
}

.shield{
    width:78px;
    height:78px;
    border-radius:24px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:linear-gradient(145deg,#899aff,#596ee5);

    box-shadow:
    0 12px 28px rgba(91,110,224,.28),
    inset 0 1px 5px rgba(255,255,255,.4);

    animation:shieldFloat 3s ease-in-out infinite;
    position:relative;
    z-index:2;
}

.shield svg{
    width:45px;
    height:45px;
    stroke:white;
    fill:none;
    stroke-width:1.8;
    stroke-linecap:round;
    stroke-linejoin:round;
}

@keyframes shieldFloat{
    50%{transform:translateY(-7px);}
}

/* Error content */

.error-number{
    font-size:58px;
    font-weight:800;
    line-height:1;
    letter-spacing:5px;
    color:#303b56;
}

.error-number span{
    color:#7182ed;
}

.error-title{
    font-size:23px;
    font-weight:800;
    color:#303b56;
    margin:10px 0 8px;
}

.error-description{
    max-width:490px;
    margin:0 auto;
    color:#788397;
    font-size:12px;
    line-height:1.9;
}

/* Information box */

.notice-box{
    display:flex;
    align-items:center;
    gap:12px;
    text-align:left;

    padding:13px 16px;
    margin:19px 0;

    border:1px solid #e3e7ff;
    border-radius:13px;

    background:linear-gradient(110deg,#f1f2ff,#f7faff);
}

.notice-icon{
    min-width:36px;
    height:36px;
    border-radius:11px;

    display:flex;
    align-items:center;
    justify-content:center;

    color:#7182ed;
    background:#e5e9ff;
}

.notice-icon svg{
    width:20px;
    height:20px;
    stroke:currentColor;
    fill:none;
    stroke-width:2;
}

.notice-title{
    color:#485573;
    font-size:11px;
    font-weight:800;
    margin-bottom:3px;
}

.notice-description{
    color:#8993a7;
    font-size:10px;
    line-height:1.6;
}

/* Login button */

.login-button{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;

    padding:13px 27px;
    border-radius:11px;

    color:white;
    background:linear-gradient(135deg,#8293f5,#6375e8);

    text-decoration:none;
    font-size:12px;
    font-weight:800;

    box-shadow:0 8px 22px rgba(102,119,231,.24);
    transition:all .3s ease;
}

.login-button:hover{
    color:white;
    transform:translateY(-4px);
    box-shadow:0 13px 28px rgba(102,119,231,.35);
}

.login-button svg{
    width:17px;
    height:17px;
    stroke:white;
    fill:none;
    stroke-width:2;
    transition:.3s;
}

.login-button:hover svg{
    transform:translateX(4px);
}

/* Footer */

.security-footer{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:10px;

    border-top:1px solid #eceeff;
    padding-top:15px;
    margin-top:21px;
}

.footer-text{
    color:#9ba4b6;
    font-size:9px;
    letter-spacing:.4px;
}

.footer-status{
    color:#667be9;
    font-weight:700;
}

/* Responsive */

@media(max-width:600px){

    .security-page{
        padding:14px;
    }

    .security-card{
        padding:25px 19px 19px;
        border-radius:21px;
    }

    .scanner{
        width:112px;
        height:112px;
    }

    .shield{
        width:70px;
        height:70px;
    }

    .error-number{
        font-size:49px;
    }

    .error-title{
        font-size:20px;
    }

    .error-description{
        font-size:11px;
    }

    .security-footer{
        justify-content:center;
        text-align:center;
    }

}

/* Short laptop screens */

@media(max-height:700px){

    .security-card{
        padding-top:17px;
        padding-bottom:14px;
    }

    .brand{
        margin-bottom:10px;
    }

    .security-badge{
        margin-bottom:9px;
    }

    .scanner{
        width:95px;
        height:95px;
        margin-bottom:7px;
    }

    .shield{
        width:62px;
        height:62px;
    }

    .shield svg{
        width:36px;
        height:36px;
    }

    .error-number{
        font-size:44px;
    }

    .error-title{
        margin:7px 0 5px;
    }

    .notice-box{
        margin:11px 0;
        padding:9px 12px;
    }

    .security-footer{
        margin-top:13px;
        padding-top:10px;
    }

}

@media(prefers-reduced-motion:reduce){

    *,*::before,*::after{
        animation:none !important;
        transition:none !important;
    }

}

</style>

</head>

<body>

<div class="security-page">

    <div class="bg-circle circle-one"></div>
    <div class="bg-circle circle-two"></div>

    <div class="particle particle-one"></div>
    <div class="particle particle-two"></div>
    <div class="particle particle-three"></div>
    <div class="particle particle-four"></div>


    <div class="security-card">

        <!-- VAXORA BRAND -->

        <div class="brand">

            <div class="brand-icon">

                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="M12 8v8"/>
                    <path d="M8 12h8"/>
                </svg>

            </div>

            <div class="brand-name">
                VAX<span>ORA</span>
            </div>

        </div>


        <!-- SECURITY BADGE -->

        <div class="security-badge">

            <span class="status-dot"></span>

            SECURITY RESTRICTION ACTIVE

        </div>


        <!-- ANIMATED SHIELD -->

        <div class="scanner">

            <div class="scanner-ring"></div>

            <div class="shield">

                <svg viewBox="0 0 24 24">

                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>

                    <path d="M9 9l6 6"/>
                    <path d="M15 9l-6 6"/>

                </svg>

            </div>

        </div>


        <!-- ERROR MESSAGE -->

        <div class="error-number">
            4<span>0</span>3
        </div>

        <h1 class="error-title">
            Access Restricted
        </h1>

        <p class="error-description">

            You are trying to access a protected area of the
            VAXORA Vaccine Management System.

            Your account does not have the required permissions
            to access this page.

        </p>


        <!-- SECURITY NOTICE -->

        <div class="notice-box">

            <div class="notice-icon">

                <svg viewBox="0 0 24 24">
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                    <path d="M10.3 3.9 2.5 18a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3l-7.8-14.1a2 2 0 0 0-3.4 0z"/>
                </svg>

            </div>

            <div>

                <div class="notice-title">
                    Protected Administrator Area
                </div>

                <div class="notice-description">

                    This section is restricted to authorized administrators.
                    Please sign in with an authorized account to continue.

                </div>

            </div>

        </div>


        <!-- LOGIN BUTTON -->

        <a href="login.php" class="login-button">

            Back to Login

            <svg viewBox="0 0 24 24">
                <path d="M5 12h14"/>
                <path d="m12 5 7 7-7 7"/>
            </svg>

        </a>


        <!-- FOOTER -->

        <div class="security-footer">

            <div class="footer-text">
                © <?php echo date('Y'); ?> VAXORA
            </div>

            <div class="footer-text footer-status">
                ● SYSTEM PROTECTED
            </div>

            <div class="footer-text">
                VACCINE MANAGEMENT SYSTEM
            </div>

        </div>

    </div>

</div>

</body>
</html>
