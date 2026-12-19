<style>
/* =========================================================
   LOGIN SKELETON
   ========================================================= */

.login-skeleton {
    position: fixed;
    inset: 0;
    z-index: 99999;

    display: flex;

    width: 100%;
    height: 100vh;

    background: #ffffff;

    opacity: 1;
    visibility: visible;

    transition:
        opacity .3s ease,
        visibility .3s ease;
}

.login-skeleton.hide {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}


/* =========================================================
   COMMON SKELETON
   ========================================================= */

.login-skeleton .skeleton {
    position: relative;

    overflow: hidden;

    background: #e9ecef;

    border-radius: 5px;
}

.login-skeleton .skeleton::after {
    content: "";

    position: absolute;
    inset: 0;

    width: 100%;
    height: 100%;

    transform: translateX(-100%);

    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255, 255, 255, 0.65) 50%,
        transparent 100%
    );

    animation: loginSkeletonShimmer 1.4s infinite;
}

@keyframes loginSkeletonShimmer {

    100% {
        transform: translateX(100%);
    }

}


/* =========================================================
   LEFT PANEL
   40%
   ========================================================= */

.login-skeleton-left {
    width: 40%;
    height: 100vh;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #ffffff;

    flex-shrink: 0;
}


/* =========================================================
   LOGIN FORM AREA
   ========================================================= */

.login-form-skeleton {
    width: 100%;
    max-width: 420px;

    padding: 40px;
}


/* =========================================================
   LOGO
   ========================================================= */

.login-form-skeleton .skeleton-logo {
    width: 150px;
    height: 38px;

    margin-bottom: 45px;
}


/* =========================================================
   TITLE
   ========================================================= */

.login-form-skeleton .skeleton-title {
    width: 190px;
    height: 25px;

    margin-bottom: 12px;
}


/* =========================================================
   SUBTITLE
   ========================================================= */

.login-form-skeleton .skeleton-subtitle {
    width: 280px;
    height: 14px;

    margin-bottom: 35px;
}


/* =========================================================
   LABEL
   ========================================================= */

.login-form-skeleton .skeleton-label {
    width: 80px;
    height: 13px;

    margin-bottom: 9px;
}


/* =========================================================
   INPUT
   ========================================================= */

.login-form-skeleton .skeleton-input {
    width: 100%;
    height: 44px;

    margin-bottom: 20px;
}


/* =========================================================
   FORGOT PASSWORD
   ========================================================= */

.login-form-skeleton .skeleton-forgot {
    width: 100px;
    height: 14px;

    margin-top: 5px;
    margin-left: auto;
    margin-bottom: 25px;
}


/* =========================================================
   LOGIN BUTTON
   ========================================================= */

.login-form-skeleton .skeleton-button {
    width: 100%;
    height: 44px;

    margin-bottom: 15px;
}


/* =========================================================
   GOOGLE BUTTON
   ========================================================= */

.login-form-skeleton .skeleton-google {
    width: 100%;
    height: 44px;
}


/* =========================================================
   RIGHT PANEL
   60%
   ========================================================= */

.login-skeleton-right {
    width: 60%;
    height: 100vh;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #f5f6f8;

    flex-shrink: 0;
}


/* =========================================================
   INTRO CONTENT
   ========================================================= */

.login-intro-skeleton {
    width: 100%;
    max-width: 650px;

    padding: 50px;
}


/* =========================================================
   INTRO TITLE
   ========================================================= */

.login-intro-skeleton .skeleton-intro-title {
    width: 330px;
    height: 32px;

    margin-bottom: 25px;
}


/* =========================================================
   INTRO TEXT
   ========================================================= */

.login-intro-skeleton .skeleton-intro-text {
    width: 100%;
    height: 15px;

    margin-bottom: 12px;
}

.login-intro-skeleton .skeleton-intro-text.short {
    width: 75%;
}


/* =========================================================
   INTRO IMAGE / ILLUSTRATION
   ========================================================= */

.login-intro-skeleton .skeleton-intro-image {
    width: 100%;
    height: 220px;

    margin-top: 35px;
}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 991.98px) {

    .login-skeleton-left {
        width: 45%;
    }

    .login-skeleton-right {
        width: 55%;
    }

    .login-form-skeleton {
        max-width: 380px;
        padding: 30px;
    }

    .login-intro-skeleton {
        max-width: 550px;
        padding: 40px;
    }

}


/* =========================================================
   TABLET / MOBILE
   ========================================================= */

@media (max-width: 767.98px) {

    .login-skeleton-left {
        width: 100%;
    }

    .login-skeleton-right {
        display: none;
    }

    .login-form-skeleton {
        max-width: 420px;
        padding: 30px;
    }

}


/* =========================================================
   SMALL MOBILE
   ========================================================= */

@media (max-width: 575.98px) {

    .login-form-skeleton {
        padding: 25px;
    }

    .login-form-skeleton .skeleton-logo {
        margin-bottom: 35px;
    }

}
</style>
<div id="loginSkeleton" class="login-skeleton">

    {{-- LEFT : LOGIN --}}
    <div class="login-skeleton-left">

        <div class="login-form-skeleton">

            {{-- Logo --}}
            <div class="skeleton skeleton-logo"></div>

            {{-- Title --}}
            <div class="skeleton skeleton-title"></div>

            {{-- Subtitle --}}
            <div class="skeleton skeleton-subtitle"></div>

            {{-- Email --}}
            <div class="skeleton skeleton-label"></div>
            <div class="skeleton skeleton-input"></div>

            {{-- Password --}}
            <div class="skeleton skeleton-label"></div>
            <div class="skeleton skeleton-input"></div>

            {{-- Forgot --}}
            <div class="skeleton skeleton-forgot"></div>

            {{-- Login --}}
            <div class="skeleton skeleton-button"></div>

            {{-- Google --}}
            <div class="skeleton skeleton-google"></div>

        </div>

    </div>


    {{-- RIGHT : INTRO --}}
    <div class="login-skeleton-right">

        <div class="login-intro-skeleton">

            <div class="skeleton skeleton-intro-title"></div>

            <div class="skeleton skeleton-intro-text"></div>
            <div class="skeleton skeleton-intro-text short"></div>

            <div class="skeleton skeleton-intro-image"></div>

        </div>

    </div>

</div>