import {
  FaBolt,
  FaBell,
  FaUsers,
  FaClipboardCheck,
} from "react-icons/fa";

import FeatureCard from "./FeatureCard";

function FeaturesSection() {
  return (
    <section className="relative py-24 bg-gray-50 overflow-hidden">

      {/* Image de fond */}
      <div
        className="absolute inset-0 bg-cover bg-center opacity-20"
        style={{
          backgroundImage: "url('/images/pourquoi-gridalert.jpg')",
        }}
      ></div>

      {/* Contenu */}
      <div className="relative z-10 max-w-7xl mx-auto px-8">

        {/* Titre */}
        <div className="text-center">

          <h2 className="text-4xl font-bold text-gray-900">
            Pourquoi choisir GridAlert ?
          </h2>

          <p className="mt-4 text-gray-600 text-lg">
            Une plateforme simple, rapide et collaborative.
          </p>

        </div>

        {/* Cartes */}
        <div className="grid grid-cols-2 gap-8 mt-16">

          <FeatureCard
            icon={<FaBolt />}
            title="Signalement rapide"
            description="Les citoyens déclarent facilement les incidents électriques."
          />

          <FeatureCard
            icon={<FaBell />}
            title="Suivi en temps réel"
            description="Le client suit l'évolution de son incident jusqu'à sa résolution."
          />

          <FeatureCard
            icon={<FaUsers />}
            title="Gestion des équipes"
            description="Le responsable technique constitue les équipes d'intervention."
          />

          <FeatureCard
            icon={<FaClipboardCheck />}
            title="Fiche automatique"
            description="La fiche d'intervention est générée automatiquement à la fin des travaux."
          />

        </div>

      </div>

    </section>
  );
}

export default FeaturesSection;