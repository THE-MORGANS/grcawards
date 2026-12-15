<style>
    /* Podium */
    .wn-podium-wrap {
        background: #fff;
        border: 1px solid #dde1ea;
        border-radius: 0;
        padding: 40px 24px 0;
        margin-top: 22px;
        position: relative;
        overflow: hidden;
    }
    .wn-podium-wrap::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 0;
    }
    .wn-podium { display: flex; align-items: flex-end; justify-content: center; gap: 18px; max-width: 720px; margin: 0 auto; }
    .wn-pod-col { flex: 1 1 0; max-width: 220px; display: flex; flex-direction: column; align-items: center; }
    .wn-pod-1 { order: 2; }
    .wn-pod-2 { order: 1; }
    .wn-pod-3 { order: 3; }

    .wn-pod-medal { width: 46px; height: 46px; border-radius: 0; display: flex; align-items: center; justify-content: center; font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 10px; box-shadow: none; }
    .wn-pod-1 .wn-pod-medal { width: 58px; height: 58px; font-size: 24px; background: #e0b55b; }
    .wn-pod-2 .wn-pod-medal { background: #a9a49a; }
    .wn-pod-3 .wn-pod-medal { background: #a8730d; }
    .wn-pod-crown { color: #e0b55b; font-size: 22px; margin-bottom: 2px; }

    .wn-pod-name { font-size: 14px; font-weight: 700; color: #1b2030; text-align: center; line-height: 1.3; margin-bottom: 4px; text-wrap: balance; min-height: 36px; display: flex; align-items: center; }
    .wn-pod-1 .wn-pod-name { font-size: 15.5px; }
    .wn-pod-score { font-size: 22px; font-weight: 800; color: #16224c; line-height: 1; font-variant-numeric: tabular-nums; }
    .wn-pod-1 .wn-pod-score { font-size: 28px; color: #16224c; }
    .wn-pod-score-lbl { font-size: 9.5px;   color: #545b6e; margin: 3px 0 12px; }

    .wn-pod-stand { width: 100%; border-radius: 0; display: flex; align-items: flex-start; justify-content: center; padding-top: 10px; font-size: 26px; font-weight: 800; color: rgba(255,255,255,.85); }
    .wn-pod-1 .wn-pod-stand { height: 130px; background: #e0b55b; }
    .wn-pod-2 .wn-pod-stand { height: 95px; background: #a9a49a; }
    .wn-pod-3 .wn-pod-stand { height: 72px; background: #a8730d; }
    .wn-pod-empty { flex: 1 1 0; max-width: 220px; text-align: center; color: #9aa5c4; font-size: 12.5px; font-style: italic; padding-bottom: 40px; }

    /* Compact variant — used when several podiums sit on one page (sectors/awards view) */
    .wn-podium-wrap.is-compact { padding: 26px 16px 0; margin-top: 16px; }
    .wn-podium-wrap.is-compact .wn-podium { gap: 10px; }
    .wn-podium-wrap.is-compact .wn-pod-medal { width: 34px; height: 34px; font-size: 13px; margin-bottom: 7px; }
    .wn-podium-wrap.is-compact .wn-pod-1 .wn-pod-medal { width: 42px; height: 42px; font-size: 16px; }
    .wn-podium-wrap.is-compact .wn-pod-name { font-size: 11.5px; min-height: 28px; }
    .wn-podium-wrap.is-compact .wn-pod-1 .wn-pod-name { font-size: 12.5px; }
    .wn-podium-wrap.is-compact .wn-pod-score { font-size: 16px; }
    .wn-podium-wrap.is-compact .wn-pod-1 .wn-pod-score { font-size: 20px; }
    .wn-podium-wrap.is-compact .wn-pod-score-lbl { margin: 2px 0 8px; }
    .wn-podium-wrap.is-compact .wn-pod-1 .wn-pod-stand { height: 80px; }
    .wn-podium-wrap.is-compact .wn-pod-2 .wn-pod-stand { height: 58px; }
    .wn-podium-wrap.is-compact .wn-pod-3 .wn-pod-stand { height: 44px; }
    .wn-podium-wrap.is-compact .wn-pod-stand { font-size: 18px; }

    /* Breakdown cards */
    .wn-breakdown { margin-top: 26px; }
    .wn-breakdown.is-compact { margin-top: 16px; }
    .wn-bd-card { border: 1px solid #dde1ea; border-radius: 0; padding: 18px 18px 16px; background: #fff; height: 100%; }
    .is-compact .wn-bd-card { padding: 13px 14px 12px; }
    .wn-bd-head { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
    .is-compact .wn-bd-head { margin-bottom: 9px; }
    .wn-bd-rank { flex-shrink: 0; width: 28px; height: 28px; border-radius: 0; display: flex; align-items: center; justify-content: center; font-size: 12.5px; font-weight: 700; color: #fff; }
    .is-compact .wn-bd-rank { width: 22px; height: 22px; font-size: 11px; }
    .wn-bd-rank.r1 { background: #e0b55b; }
    .wn-bd-rank.r2 { background: #545b6e; }
    .wn-bd-rank.r3 { background: #b0691f; }
    .wn-bd-name { font-size: 13.5px; font-weight: 700; color: #1b2030; line-height: 1.3; }
    .is-compact .wn-bd-name { font-size: 12px; }
    .wn-bd-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; padding: 7px 0; border-bottom: 1px dashed #dde1ea; }
    .is-compact .wn-bd-row { font-size: 11px; padding: 5px 0; }
    .wn-bd-row:last-of-type { border-bottom: none; }
    .wn-bd-row .lbl { color: #545b6e; }
    .wn-bd-row .expr { font-variant-numeric: tabular-nums; color: #1b2030; font-weight: 600; }
    .wn-bd-total { margin-top: 10px; padding-top: 10px; border-top: 2px solid #dde1ea; display: flex; align-items: center; justify-content: space-between; }
    .is-compact .wn-bd-total { margin-top: 7px; padding-top: 7px; }
    .wn-bd-total .lbl { font-size: 11.5px; font-weight: 700;   color: #16224c; }
    .wn-bd-total .val { font-size: 19px; font-weight: 800; color: #16224c; font-variant-numeric: tabular-nums; }
    .is-compact .wn-bd-total .val { font-size: 16px; }

    .wn-capture { background: #f7f8fb; border-radius: 0; padding: 1px; }

    /* Inside an award-card (sector overview list), the podium is already
       nested in a bordered white card — its own card chrome (border,
       background, .wn-capture's grey backdrop) just stacks a second and
       third box on top of the first with almost no gap between them,
       reading as one over-cluttered edge rather than three cards. Drop
       the inner chrome there and let .award-card be the only boundary. */
    .award-card .wn-capture { background: none; padding: 0; border-radius: 0; }
    .award-card .wn-podium-wrap.is-compact {
        background: none;
        border: none;
        border-radius: 0;
        padding: 18px 0 0;
        margin-top: 4px;
    }
    .award-card .wn-podium-wrap.is-compact::before { left: 0; right: 0; border-radius: 0; }

    .wn-mini-export {
        display: inline-flex; align-items: center; gap: 5px;
        margin-top: 12px; background: none; border: none; padding: 0;
        font-size: 11.5px; font-weight: 600; color: #16224c;
    }
    .wn-mini-export:hover { color: #16224c; text-decoration: underline; }

    @media print {
        .side-nav, .navbar-custom, .footer, .wn-export-row, .wn-mini-export { display: none !important; }
        .content-page { margin-left: 0 !important; }
    }

    /* Demotion UI */
    .wn-demote-trigger {
        font-size: 10.5px; font-weight: 600; color: #b3261e; text-decoration: none;
        display: inline-flex; align-items: center; gap: 3px; opacity: .7; transition: opacity .15s; margin-top: 4px;
    }
    .wn-demote-trigger:hover { opacity: 1; color: #b3261e; text-decoration: underline; }

    .wn-demoted-badge {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 10px; font-weight: 700; color: #b0691f; background: rgba(176,105,31,.1);
        border-radius: 0; padding: 3px 10px; margin: 4px 0 0; cursor: help;
    }

    .wn-withheld-banner {
        display: flex; align-items: flex-start; gap: 10px;
        background: #f7f8fb; border: 1px solid rgba(22,34,76,.3); color: #16224c;
        border-radius: 0; padding: 12px 16px; margin-bottom: 16px; font-size: 13px;
    }
    .wn-withheld-banner.is-compact { padding: 8px 12px; margin-bottom: 10px; font-size: 12px; }
    .wn-withheld-banner i { font-size: 18px; margin-top: 1px; flex-shrink: 0; }
    .wn-withheld-banner strong { display: block; margin-bottom: 2px; }
    .wn-withheld-banner span { color: #16224c; }

    .wn-demotion-history { margin-top: 26px; border-top: 1px solid #dde1ea; padding-top: 18px; }
    .wn-demotion-history h6 { font-size: 11px; font-weight: 700;   color: #545b6e; margin-bottom: 12px; }
    .wn-demotion-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px dashed #dde1ea; }
    .wn-demotion-row:last-child { border-bottom: none; }
    .wn-demotion-row .nm { font-size: 12.5px; font-weight: 700; color: #1b2030; }
    .wn-demotion-row .meta { font-size: 11px; color: #545b6e; margin: 2px 0 4px; }
    .wn-demotion-row .reason { font-size: 12px; color: #545b6e; }

    @media print {
        .wn-demote-trigger, .wn-demotion-history form { display: none !important; }
    }
</style>
