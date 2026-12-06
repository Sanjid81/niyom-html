// Vendor CSS first, so theme styles in index.scss can override it.
import "swiper/css";
import "swiper/css/effect-fade";
import "../styles/index.scss";
import initHeader from "./components/header";
import initFooter from "./components/footer";
import initHomeBanner from "./components/home-banner";
import initHomeWhatWeDo from "./components/home-what-we-do";
import initHomeInsights from "./components/home-insights";
import initHomeExpertise from "./components/home-expertise";
import initSharedFaq from "./components/shared-faq";
import initEventsHub from "./components/events-hub";
import initInsights from "./components/insights";
import initWorkWithUs from "./components/work-with-us";
import initSelectDropdowns from "./components/select-dropdown";
import initAboutWork from "./components/about-work";
import initTabIndicators from "./components/tab-indicator";
import initCursorFollow from "./components/cursor-follow";
import initScrollReveal from "./components/scroll-reveal";

document.addEventListener("DOMContentLoaded", () => {
  initHeader();
  initFooter();
  initHomeBanner();
  initHomeWhatWeDo();
  initHomeInsights();
  initHomeExpertise();
  initSharedFaq();
  initEventsHub();
  initInsights();
  initWorkWithUs();
  initSelectDropdowns();
  initAboutWork();
  initTabIndicators();
  initCursorFollow();
  initScrollReveal(); // Last: other components may change the layout first.
});
