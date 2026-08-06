// Import de la barre de navigation
import Navbar from "../../components/layout/Navbar";
import HeroSection from "../../components/common/HeroSection";
import FeaturesSection from "../../components/common/FeaturesSection";
import CTASection from "../../components/common/CTASection";
import Footer from "../../components/layout/Footer";

// Composant de la page d'accueil
function Home() {
  return (
    <>
      <Navbar />
      <HeroSection />
      <FeaturesSection />
      <CTASection />
        <Footer />
    </>
  );
}

export default Home;