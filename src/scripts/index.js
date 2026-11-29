// Vendor CSS first, so theme styles in index.scss can override it.
import "swiper/css";
import "swiper/css/effect-fade";
import "../styles/index.scss";
import initHeader from "./components/header";
import initFooter from "./components/footer";
import initHomeBanner from "./components/home-banner";
import initHomeWhatWeDo from "./components/home-what-we-do";
import initHomeInsights from "./components/home-insights";
import initSharedFaq from "./components/shared-faq";
import initEventsHub from "./components/events-hub";
import initInsights from "./components/insights";
import initWorkWithUs from "./components/work-with-us";

document.addEventListener("DOMContentLoaded", () => {
  initHeader();
  initFooter();
  initHomeBanner();
  initHomeWhatWeDo();
  initHomeInsights();
  initSharedFaq();
  initEventsHub();
  initInsights();
  initWorkWithUs();
});
