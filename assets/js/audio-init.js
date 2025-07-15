(function ($) {

    // Core function: initialize player and custom icons
    function initPlayerAndIcons($container) {
        const $audio = $container.find('audio.trad-audio-player');

        // Don't re-initialize if already done
        if (!$audio.length || $audio.hasClass('mejs-initialized')) return;

        const features = $audio.data('features') || 'playpause,progress,current,duration,volume';
        const volume = parseFloat($audio.data('volume')) || 0.7;

        $audio.mediaelementplayer({
            features: features.split(','),
            audioWidth: '100%',
            audioHeight: 40,
            startVolume: volume,
            success: function (mediaElement) {
                $audio.addClass('mejs-initialized');

                // Reset play button on end
                mediaElement.addEventListener('ended', function () {
                    const $btn = $(mediaElement)
                        .closest('.mejs__container')
                        .find('.mejs__playpause-button');
                    $btn.removeClass('mejs__pause mejs__replay')
                        .addClass('mejs__play')
                        .attr('aria-label', 'Play');
                });

                // Icon updater
                const getIcons = () => ({
                    playIcon: $container.data('icon-play') || 'fas fa-play',
                    pauseIcon: $container.data('icon-pause') || 'fas fa-pause',
                    muteIcon: $container.data('icon-mute') || 'fas fa-volume-mute',
                    unmuteIcon: $container.data('icon-unmute') || 'fas fa-volume-up'
                });

                const updateIcons = () => {
                    const { playIcon, pauseIcon, muteIcon, unmuteIcon } = getIcons();
                    $container.find('.mejs__button > button').css('background', 'none');

                    const $play = $container.find('.mejs__play > button');
                    const $pause = $container.find('.mejs__pause > button');
                    if ($play.length) $play.html(`<i class="${playIcon}"></i>`);
                    if ($pause.length) $pause.html(`<i class="${pauseIcon}"></i>`);

                    const $mute = $container.find('.mejs__mute > button');
                    const $unmute = $container.find('.mejs__unmute > button');
                    if ($mute.length) $mute.html(`<i class="${muteIcon}"></i>`);
                    if ($unmute.length) $unmute.html(`<i class="${unmuteIcon}"></i>`);
                };

                // Initial icon render
                setTimeout(updateIcons, 500);

                // Re-render on state changes
                $audio.on('play pause volumechange', () => {
                    setTimeout(updateIcons, 100);
                });
            }
        });
    }

    // Utility to loop through all widget instances
    function initAllInstances() {
        $('.elementor-widget-trad-audio-player').each(function () {
            const $container = $(this).find('.trad-audio-container');
            initPlayerAndIcons($container);
        });
    }

    // ✅ Elementor Hook (Frontend + Editor)
    $(window).on('elementor/frontend/init', function () {
        // Called when widget renders in live + editor
        elementorFrontend.hooks.addAction('frontend/element_ready/trad-audio-player.default', function ($scope) {
            const $container = $scope.find('.trad-audio-container');
            initPlayerAndIcons($container);
        });

        // ✅ Editor Mode Specific: Listen to control changes
        if (elementor.isEditMode()) {
            elementor.channels.editor.on('change', function () {
                // After control value changes, re-init all instances
                setTimeout(initAllInstances, 500);
            });
        }
    });

    // ✅ For live frontend (non-editor)
    $(document).ready(function () {
        initAllInstances();
    });

})(jQuery);
