const Main  = {
    initLoad: function() {
    },

    initReady: function() {
        this.scrollTo();
        this.initMobileMenu()
    },

    initMobileMenu: function() {
        jQuery(document).on('click', ".open-menu", function() {
            this.showHideMenu(true);
        }.bind(this))
        jQuery(document).on('click', ".close-menu", function() {
            this.showHideMenu(false);
        }.bind(this))
    },

    showHideMenu: function(status) {
        if(status) document.querySelector('body').classList.add('header-open');
        else document.querySelector('body').classList.remove('header-open');
    },

    scrollTo: function() {
        jQuery(document).on('click', '.scrollTo', function(e) {
            e.preventDefault();
            const id_block = jQuery(e.target).data('id')
            if(id_block !== undefined) {
                this.scrollToElem(id_block)
            }
        }.bind(this))
    },

    scrollToElem: function(id, topMove) {
        if (topMove === undefined) {
            topMove = jQuery(window).width() <= 992 ? -120 : -100;
        }
        var elem = document.getElementById(id)
        if (elem !== undefined && elem !== null) {
            var top = jQuery(elem).offset().top
            top = top + topMove;
            jQuery('html, body').animate({ scrollTop: top }, 'slow');
            window.history.replaceState(null, null, window.location.pathname + window.location.search);
        }
    },
}

document.addEventListener("DOMContentLoaded", function() {
    try {
        Main.initReady()
    } catch(e) {
        console.log("Error Init Ready Main", e)
    }
});

window.addEventListener("load", (event) => {
    try {
        Main.initLoad()
    } catch(e) {
        console.log("Error Init Loaded Main", e)
    }
})