<?php
// Translation Engine and Toggle Button
?>
<button id="langToggle" class="btn btn-primary shadow lang-btn-fixed" onclick="toggleLanguage()">
    <i class="bi bi-translate me-2"></i> සිංහල (Sinhala)
</button>

<div id="google_translate_element" style="display:none;"></div>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en', 
            includedLanguages: 'en,si', 
            autoDisplay: false
        }, 'google_translate_element');
    }

    function toggleLanguage() {
        var selectField = document.querySelector("select.goog-te-combo");
        var btn = document.getElementById("langToggle");

        if (selectField) {
            if (selectField.value !== 'si') {
                selectField.value = 'si';
                btn.innerHTML = '<i class="bi bi-translate me-2"></i> English Mode';
                btn.classList.replace('btn-primary', 'btn-danger');
            } else {
                selectField.value = 'en';
                btn.innerHTML = '<i class="bi bi-translate me-2"></i> සිංහල (Sinhala)';
                btn.classList.replace('btn-danger', 'btn-primary');
            }
            selectField.dispatchEvent(new Event('change'));
        }
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
    /* 1. FORCE THE BODY TO IGNORE GOOGLE'S TOP BAR PADDING */
    body { 
        top: 0 !important; 
        position: static !important; 
        padding-top: 70px !important; /* Adjust this based on your navbar height */
    }

    /* 2. HIDE ALL GOOGLE TRANSLATE UI ELEMENTS */
    .goog-te-banner-frame.skiptranslate, 
    .goog-te-gadget-icon,
    .goog-logo-link, 
    #goog-gt-tt, 
    .skiptranslate iframe { 
        display: none !important; 
    }

    /* 3. ENSURE NAVBAR IS ALWAYS ON TOP */
    .navbar {
        z-index: 2000 !important; /* Very high z-index */
    }

    /* 4. POSITION THE TOGGLE BUTTON BELOW THE NAVBAR */
    .lang-btn-fixed { 
        position: fixed; 
        top: 90px; /* Sits just below the navbar */
        right: 20px; 
        z-index: 1500; /* Lower than navbar, higher than content */
        border-radius: 30px; 
        font-weight: 600; 
        padding: 8px 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        border: 2px solid #fff;
    }

    /* Remove blue highlights Google adds to translated text */
    font { 
        background-color: transparent !important; 
        box-shadow: none !important; 
    }
</style>