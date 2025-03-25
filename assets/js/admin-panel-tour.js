const APTO_TOUR_COMPLETED_STORAGE_PREFIX = "apto_tour_completed_";
const APTO_TIME_BETWEEN_TOURS = 300;

/**
 * Start the tour for the current page on page load.
 */
jQuery(document).ready(function () {
    /* Ensure a tour exists for the current page and it hasn't been completed */
    if (
        apto_data.tours.some(tour => tour.apto_target_page === apto_data.target_page) &&
        !wpatIsTourCompleted(apto_data.target_page) &&
        apto_data.auto_start_tours
    ) {
        setTimeout(() => wpatStartTour(), APTO_TIME_BETWEEN_TOURS);
    }
});

/**
 * Start the tour for the current page.
 */
function wpatStartTour() {
    var aptoTargetPage = apto_data.target_page;
    var aptoMatchingTours = apto_data.tours.filter(tour => tour.apto_target_page === aptoTargetPage);

    console.log(aptoTargetPage);

    if (!aptoMatchingTours.length) {
        console.warn("No tours available for this page.");
        alert("No tours available for this page.");
        return;
    }

    if (!aptoMatchingTours.some(tour => tour.apto_steps && tour.apto_steps.length > 0)) {
        console.warn("Steps are missing for some tour in this page.");
        return;
    }

    runToursSequentially(aptoMatchingTours);
}

/**
 * Run tours sequentially.
 */
function runToursSequentially(aptoTours, aptoIndex = 0) {
    if (aptoIndex >= aptoTours.length) {
        return;
    }

    var aptoCurrentTour = aptoTours[aptoIndex];
    var aptoTargetPage = aptoCurrentTour.apto_target_page;

    var tour = introJs();
    tour.setOptions({
        steps: aptoCurrentTour.apto_steps,
        showProgress: aptoCurrentTour.apto_show_progress,
        showBullets: aptoCurrentTour.apto_show_bullets,
        exitOnOverlayClick: aptoCurrentTour.apto_exit_on_overlay,
        exitOnEsc: aptoCurrentTour.apto_exit_on_esc,
        nextLabel: aptoCurrentTour.apto_next_label || "Next",
        prevLabel: aptoCurrentTour.apto_prev_label || "Back",
        doneLabel: aptoCurrentTour.apto_done_label || "Finish"
    });

    /* When the current tour finishes, start the next one */
    tour.oncomplete(function () {
        wpatSetTourCompleted(aptoTargetPage);
        setTimeout(() => runToursSequentially(aptoTours, aptoIndex + 1), APTO_TIME_BETWEEN_TOURS);
    });

    tour.onexit(function () {
        wpatSetTourCompleted(aptoTargetPage);
    });

    /* Start the current tour */
    tour.start();
}

/**
 * Reset all tour progress.
 */
function wpatClearTourStorage() {
    if (confirm("Are you sure you want to reset all tour progress?")) {
        Object.keys(localStorage).forEach((key) => {
            if (key.startsWith(APTO_TOUR_COMPLETED_STORAGE_PREFIX)) {
                localStorage.removeItem(key);
            }
        });

        alert("All tours have been reset.");
        location.reload();
    }
}

/**
 * Check if the tour for the target page has been completed.
 */
function wpatIsTourCompleted(aptoTargetPage) {
    return localStorage.getItem(APTO_TOUR_COMPLETED_STORAGE_PREFIX + aptoTargetPage) === 'true';
}

/**
 * Mark the tour for the target page as completed.
 */
function wpatSetTourCompleted(aptoTargetPage) {
    localStorage.setItem(APTO_TOUR_COMPLETED_STORAGE_PREFIX + aptoTargetPage, 'true');
}

/**
 * Unset the tour for the target page as completed.
 */
function wpatUnsetTourCompleted(aptoTargetPage) {
    localStorage.removeItem(APTO_TOUR_COMPLETED_STORAGE_PREFIX + aptoTargetPage);
}
