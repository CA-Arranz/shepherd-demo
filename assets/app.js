// FILE: assets/app.js
(function () {
    'use strict';

    const userId = Number(window.APP_CONFIG.userId || 0);
    const tourCompleted = Number(window.APP_CONFIG.tourCompleted || 0);

    const startTourBtn = document.getElementById('startTourBtn');
    const resetTourBtn = document.getElementById('resetTourBtn');
    const helpTourBtn = document.getElementById('helpTourBtn');

    function postTourState(completed) {
        return fetch('save_tour_state.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                user_id: String(userId),
                completed: completed ? '1' : '0'
            })
        })
        .then(function (res) {
            return res.json();
        })
        .catch(function (err) {
            console.error('Tour state save failed:', err);
        });
    }

    const tour = new Shepherd.Tour({
        useModalOverlay: true,
        defaultStepOptions: {
            cancelIcon: {
                enabled: true
            },
            classes: 'shadow-md',
            scrollTo: {
                behavior: 'smooth',
                block: 'center'
            }
        }
    });

    tour.addStep({
        id: 'welcome-step',
        title: 'Welcome',
        text: 'This is your dashboard. This guided tour will show the main parts of the page.',
        attachTo: {
            element: '#welcomeCard',
            on: 'bottom'
        },
        highlightClass: 'tour-highlight',
        buttons: [
            {
                text: 'Next',
                action: tour.next
            }
        ]
    });

    tour.addStep({
        id: 'sidebar-step',
        title: 'Sidebar Navigation',
        text: 'Use this sidebar to move between sections like Dashboard, Projects, Reports, and Settings.',
        attachTo: {
            element: '#sidebar',
            on: 'right'
        },
        highlightClass: 'tour-highlight',
        buttons: [
            {
                text: 'Back',
                action: tour.back
            },
            {
                text: 'Next',
                action: tour.next
            }
        ]
    });

    tour.addStep({
        id: 'new-project-step',
        title: 'Create a Project',
        text: 'Click this button to create a new project. In a real app, this would open a form or modal.',
        attachTo: {
            element: '#newProjectBtn',
            on: 'bottom'
        },
        highlightClass: 'tour-highlight',
        buttons: [
            {
                text: 'Back',
                action: tour.back
            },
            {
                text: 'Next',
                action: tour.next
            }
        ]
    });

    tour.addStep({
        id: 'reports-step',
        title: 'Reports Area',
        text: 'This section would normally show analytics, exports, or summaries for the user.',
        attachTo: {
            element: '#reportCard',
            on: 'bottom'
        },
        highlightClass: 'tour-highlight',
        buttons: [
            {
                text: 'Back',
                action: tour.back
            },
            {
                text: 'Next',
                action: tour.next
            }
        ]
    });

    tour.addStep({
        id: 'finish-step',
        title: 'Tour Complete',
        text: 'You have finished the demo tour. We will now save that this user completed it.',
        attachTo: {
            element: '#helpCard',
            on: 'top'
        },
        highlightClass: 'tour-highlight',
        buttons: [
            {
                text: 'Back',
                action: tour.back
            },
            {
                text: 'Finish',
                action: function () {
                    postTourState(true).finally(function () {
                        tour.complete();
                    });
                }
            }
        ]
    });

    tour.on('cancel', function () {
        console.log('Tour cancelled');
    });

    tour.on('complete', function () {
        console.log('Tour completed');
    });

    startTourBtn.addEventListener('click', function () {
        tour.start();
    });

    helpTourBtn.addEventListener('click', function () {
        tour.start();
    });

    resetTourBtn.addEventListener('click', function () {
        postTourState(false).finally(function () {
            window.location.reload();
        });
    });

    // Auto-start only if the user has not completed the tour yet
    if (tourCompleted === 0) {
        window.addEventListener('load', function () {
            setTimeout(function () {
                tour.start();
            }, 500);
        });
    }
})();