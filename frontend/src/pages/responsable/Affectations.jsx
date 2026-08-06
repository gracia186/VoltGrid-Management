import { useState } from "react";
import { FaTools, FaCheckCircle, FaChevronDown, FaChevronUp } from "react-icons/fa";

const affectationsData = [
  {
    id: "AFF-001",
    incident: "INC-001",
    titre: "Panne générale",
    quartier: "Akpakpa",
    client: "Ariane Zossoungbo",
    numero_abonne: "SBEE-2024-001",
    priorite: "Haute",
    date_affectation: "25/07/2026",
    statut: "En attente d'équipe",
    techniciens_selectionnes: [],
  },
  {
    id: "AFF-002",
    incident: "INC-004",
    titre: "Court-circuit",
    quartier: "Godomey",
    client: "Pascal Dossou",
    numero_abonne: "SBEE-2024-004",
    priorite: "Haute",
    date_affectation: "22/07/2026",
    statut: "Équipe constituée",
    techniciens_selectionnes: [1, 3],
  },
  {
    id: "AFF-003",
    incident: "INC-005",
    titre: "Coupure secteur",
    quartier: "Zogbo",
    client: "Fatou Bello",
    numero_abonne: "SBEE-2024-005",
    priorite: "Moyenne",
    date_affectation: "21/07/2026",
    statut: "Équipe constituée",
    techniciens_selectionnes: [2],
  },
];

const techniciens = [
  { id: 1, nom: "Brice Amoussou", specialite: "Électricité haute tension", disponible: true },
  { id: 2, nom: "Gilles Houénou", specialite: "Réseaux électriques", disponible: true },
  { id: 3, nom: "Serge Kpodékon", specialite: "Maintenance transformateur", disponible: true },
  { id: 4, nom: "Théodore Agbantou", specialite: "Électricité basse tension", disponible: false },
  { id: 5, nom: "Aurèle Dansou", specialite: "Réseaux électriques", disponible: true },
  { id: 6, nom: "Franck Zinsou", specialite: "Maintenance transformateur", disponible: false },
];

const prioriteColor = {
  Haute: "bg-red-100 text-red-600",
  Moyenne: "bg-yellow-100 text-yellow-600",
  Basse: "bg-blue-100 text-blue-600",
};

function Affectations() {
  const [affectations, setAffectations] = useState(affectationsData);
  const [ouvert, setOuvert] = useState(null);

  const toggleOuvert = (id) => {
    setOuvert(ouvert === id ? null : id);
  };

  const toggleTechnicien = (affId, techId) => {
    setAffectations((prev) =>
      prev.map((aff) => {
        if (aff.id !== affId) return aff;
        const deja = aff.techniciens_selectionnes.includes(techId);
        return {
          ...aff,
          techniciens_selectionnes: deja
            ? aff.techniciens_selectionnes.filter((t) => t !== techId)
            : [...aff.techniciens_selectionnes, techId],
        };
      })
    );
  };

  const handleValider = (affId) => {
    setAffectations((prev) =>
      prev.map((aff) =>
        aff.id === affId
          ? { ...aff, statut: "Équipe constituée" }
          : aff
      )
    );
    setOuvert(null);
  };

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">Affectations</h2>
      <p className="text-gray-500 mt-2">
        Constituez les équipes pour chaque incident qui vous a été affecté.
      </p>

      <div className="flex flex-col gap-4 mt-8">
        {affectations.map((aff) => (
          <div key={aff.id} className="bg-white rounded-2xl shadow-sm overflow-hidden">

            {/* En-tête de la carte */}
            <div
              className="flex items-center justify-between p-6 cursor-pointer hover:bg-gray-50 transition"
              onClick={() => toggleOuvert(aff.id)}
            >

              <div className="flex items-center gap-4">

                <div>
                  <div className="flex items-center gap-3 mb-1">
                    <p className="font-bold text-gray-800">{aff.incident} — {aff.titre}</p>
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${prioriteColor[aff.priorite]}`}>
                      {aff.priorite}
                    </span>
                  </div>
                  <p className="text-sm text-gray-500">
                    {aff.quartier} · {aff.client} · N° {aff.numero_abonne}
                  </p>
                </div>

              </div>

              <div className="flex items-center gap-4">

                <span
                  className={`text-xs font-semibold px-3 py-1 rounded-full ${
                    aff.statut === "Équipe constituée"
                      ? "bg-green-100 text-green-600"
                      : "bg-gray-100 text-gray-500"
                  }`}
                >
                  {aff.statut}
                </span>

                {ouvert === aff.id ? (
                  <FaChevronUp className="text-gray-400" />
                ) : (
                  <FaChevronDown className="text-gray-400" />
                )}

              </div>

            </div>

            {/* Panel de sélection des techniciens */}
            {ouvert === aff.id && (
              <div className="border-t px-6 pb-6 pt-4">

                <p className="text-sm font-semibold text-gray-600 mb-4">
                  Sélectionnez les techniciens pour cette intervention :
                </p>

                <div className="grid grid-cols-2 gap-3 mb-6">
                  {techniciens.map((tech) => (
                    <label
                      key={tech.id}
                      className={`flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition ${
                        !tech.disponible
                          ? "opacity-40 cursor-not-allowed border-gray-100 bg-gray-50"
                          : aff.techniciens_selectionnes.includes(tech.id)
                          ? "border-red-600 bg-red-50"
                          : "border-gray-100 hover:border-red-200"
                      }`}
                    >
                      <div className="flex items-center gap-3">
                        <input
                          type="checkbox"
                          disabled={!tech.disponible}
                          checked={aff.techniciens_selectionnes.includes(tech.id)}
                          onChange={() => tech.disponible && toggleTechnicien(aff.id, tech.id)}
                          className="accent-red-700 w-4 h-4"
                        />
                        <div>
                          <p className="font-semibold text-gray-700 text-sm">{tech.nom}</p>
                          <p className="text-xs text-gray-400">{tech.specialite}</p>
                        </div>
                      </div>

                      <span
                        className={`text-xs font-semibold px-2 py-1 rounded-full ${
                          tech.disponible
                            ? "bg-green-100 text-green-600"
                            : "bg-gray-100 text-gray-400"
                        }`}
                      >
                        {tech.disponible ? "Disponible" : "Indisponible"}
                      </span>

                    </label>
                  ))}
                </div>

                {aff.statut === "Équipe constituée" ? (
                  <div className="flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl p-4 text-green-700 font-semibold">
                    <FaCheckCircle />
                    Équipe déjà constituée pour cet incident.
                  </div>
                ) : (
                  <button
                    onClick={() => handleValider(aff.id)}
                    disabled={aff.techniciens_selectionnes.length === 0}
                    className={`w-full flex items-center justify-center gap-3 py-3 rounded-xl font-semibold transition ${
                      aff.techniciens_selectionnes.length === 0
                        ? "bg-gray-100 text-gray-400 cursor-not-allowed"
                        : "bg-red-700 text-white hover:bg-red-800"
                    }`}
                  >
                    <FaTools />
                    Valider l'équipe ({aff.techniciens_selectionnes.length} technicien
                    {aff.techniciens_selectionnes.length > 1 ? "s" : ""})
                  </button>
                )}

              </div>
            )}

          </div>
        ))}
      </div>

    </div>
  );
}

export default Affectations;