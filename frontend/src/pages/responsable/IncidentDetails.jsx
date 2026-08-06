import { useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import {
  FaArrowLeft,
  FaMapMarkerAlt,
  FaUser,
  FaIdCard,
  FaExclamationTriangle,
  FaTools,
  FaCheckCircle,
  FaClipboardList,
} from "react-icons/fa";

const incidentsData = {
  "INC-001": {
    id: "INC-001",
    titre: "Panne générale",
    quartier: "Akpakpa",
    client: "Ariane Zossoungbo",
    numero_abonne: "SBEE-2024-001",
    type: "Panne",
    statut: "En attente",
    priorite: "Haute",
    date: "25/07/2026",
    description:
      "Coupure totale de courant dans tout le quartier depuis ce matin 6h. Plusieurs ménages affectés. Transformateur possiblement en cause.",
    photo: null,
    commentaire: null,
    duree: null,
  },
  "INC-002": {
    id: "INC-002",
    titre: "Coupure de courant",
    quartier: "Cadjèhoun",
    client: "Lionel Agbodé",
    numero_abonne: "SBEE-2024-002",
    type: "Coupure",
    statut: "En cours",
    priorite: "Moyenne",
    date: "24/07/2026",
    description:
      "Coupure intermittente depuis 3 jours. Le courant revient et repart toutes les 2 heures environ.",
    photo: null,
    commentaire: null,
    duree: null,
  },
  "INC-003": {
    id: "INC-003",
    titre: "Anomalie sur poteau",
    quartier: "Fidjrossè",
    client: "Mariette Hounsou",
    numero_abonne: "SBEE-2024-003",
    type: "Anomalie",
    statut: "Terminé",
    priorite: "Basse",
    date: "23/07/2026",
    description:
      "Poteau électrique incliné dangeureusement suite à de fortes pluies. Risque de chute signalé par des riverains.",
    photo: null,
    commentaire: "Poteau redressé et sécurisé. Câbles retendus et isolants remplacés. Aucune coupure constatée après intervention.",
    duree: 120,
  },
  "INC-004": {
    id: "INC-004",
    titre: "Court-circuit",
    quartier: "Godomey",
    client: "Pascal Dossou",
    numero_abonne: "SBEE-2024-004",
    type: "Panne",
    statut: "En attente",
    priorite: "Haute",
    date: "22/07/2026",
    description:
      "Un court-circuit a été détecté sur la ligne principale. Des étincelles ont été observées sur un poteau électrique.",
    photo: null,
    commentaire: null,
    duree: null,
  },
  "INC-006": {
    id: "INC-006",
    titre: "Poteau incliné",
    quartier: "Gbégamey",
    client: "Roméo Tchéou",
    numero_abonne: "SBEE-2024-006",
    type: "Anomalie",
    statut: "Terminé",
    priorite: "Basse",
    date: "20/07/2026",
    description:
      "Poteau fortement incliné après le passage d'un camion. La base du poteau est endommagée.",
    photo: null,
    commentaire: "Poteau remplacé et nouvelle ligne posée. Zone sécurisée pendant toute la durée de l'intervention.",
    duree: 155,
  },
};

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

function IncidentDetails() {
  const { id } = useParams();
  const navigate = useNavigate();
  const incident = incidentsData[id];

  const [selectionnes, setSelectionnes] = useState([]);
  const [statut, setStatut] = useState(incident?.statut || "En attente");
  const [affecte, setAffecte] = useState(false);
  const [commentaire, setCommentaire] = useState("");
  const [duree, setDuree] = useState("");
  const [cloture, setCloture] = useState(incident?.statut === "Terminé");
  const [erreurCloture, setErreurCloture] = useState(false);

  if (!incident) {
    return (
      <div className="text-center py-20 text-gray-400">
        Incident introuvable.
      </div>
    );
  }

  const toggleTechnicien = (techId) => {
    setSelectionnes((prev) =>
      prev.includes(techId)
        ? prev.filter((t) => t !== techId)
        : [...prev, techId]
    );
  };

  const handleAffecter = () => {
    if (selectionnes.length === 0) return;
    setAffecte(true);
    setStatut("En cours");
  };

  const handleStatutChange = (e) => {
    setStatut(e.target.value);
  };

  const handleCloture = () => {
    if (!commentaire.trim() || !duree.trim()) {
      setErreurCloture(true);
      return;
    }
    setErreurCloture(false);
    setCloture(true);
    setStatut("Terminé");
  };

  const statutBadgeColor = {
    "En attente": "bg-gray-100 text-gray-600 border-gray-300",
    "En cours": "bg-orange-100 text-orange-600 border-orange-300",
    Terminé: "bg-green-100 text-green-600 border-green-300",
  };

  return (
    <div>

      <button
        onClick={() => navigate(-1)}
        className="flex items-center gap-2 text-gray-500 hover:text-red-700 transition mb-6"
      >
        <FaArrowLeft />
        Retour aux incidents
      </button>

      <div className="flex items-center justify-between mb-8">
        <div>
          <h2 className="text-3xl font-bold text-gray-800">
            {incident.titre}
          </h2>
          <p className="text-gray-500 mt-1">
            {incident.id} — {incident.date}
          </p>
        </div>

        <div className="flex items-center gap-3">
          <span className={`text-sm font-semibold px-4 py-2 rounded-full ${prioriteColor[incident.priorite]}`}>
            Priorité {incident.priorite}
          </span>

          {/* Liste déroulante statut — désactivée si déjà terminé */}
          {cloture ? (
            <span className="text-sm font-semibold px-4 py-2 rounded-full bg-green-100 text-green-600">
              Terminé
            </span>
          ) : (
            <select
              value={statut}
              onChange={handleStatutChange}
              disabled={!affecte}
              className={`text-sm font-semibold px-4 py-2 rounded-full border-2 outline-none transition ${
                !affecte
                  ? "opacity-50 cursor-not-allowed border-gray-200 bg-gray-50 text-gray-400"
                  : statutBadgeColor[statut]
              }`}
            >
              <option value="En attente">En attente</option>
              <option value="En cours">En cours</option>
              <option value="Terminé">Terminé</option>
            </select>
          )}
        </div>
      </div>

      <div className="grid grid-cols-2 gap-6">

        {/* Colonne gauche */}
        <div className="flex flex-col gap-6">

          <div className="bg-white rounded-2xl shadow-sm p-6">
            <h3 className="text-lg font-bold text-gray-800 mb-5">
              Informations de l'incident
            </h3>
            <div className="flex flex-col gap-4">

              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                  <FaUser />
                </div>
                <div>
                  <p className="text-xs text-gray-400">Client</p>
                  <p className="font-semibold text-gray-700">{incident.client}</p>
                </div>
              </div>

              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                  <FaIdCard />
                </div>
                <div>
                  <p className="text-xs text-gray-400">Numéro d'abonné SBEE</p>
                  <p className="font-semibold text-gray-700">{incident.numero_abonne}</p>
                </div>
              </div>

              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                  <FaMapMarkerAlt />
                </div>
                <div>
                  <p className="text-xs text-gray-400">Localisation</p>
                  <p className="font-semibold text-gray-700">{incident.quartier}</p>
                </div>
              </div>

              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                  <FaExclamationTriangle />
                </div>
                <div>
                  <p className="text-xs text-gray-400">Type d'incident</p>
                  <p className="font-semibold text-gray-700">{incident.type}</p>
                </div>
              </div>

            </div>
          </div>

          <div className="bg-white rounded-2xl shadow-sm p-6">
            <h3 className="text-lg font-bold text-gray-800 mb-3">
              Description
            </h3>
            <p className="text-gray-600 leading-relaxed">
              {incident.description}
            </p>
          </div>

          <div className="bg-white rounded-2xl shadow-sm p-6">
            <h3 className="text-lg font-bold text-gray-800 mb-3">
              Photo jointe
            </h3>
            {incident.photo ? (
              <img
                src={incident.photo}
                alt="Incident"
                className="rounded-xl w-full object-cover max-h-48"
              />
            ) : (
              <div className="bg-gray-50 rounded-xl h-32 flex items-center justify-center text-gray-400">
                Aucune photo jointe
              </div>
            )}
          </div>

          {/* Compte-rendu en lecture seule si incident déjà terminé */}
          {incident.statut === "Terminé" && incident.commentaire && (
            <div className="bg-green-50 border border-green-200 rounded-2xl p-6">
              <div className="flex items-center gap-2 mb-4">
                <FaCheckCircle className="text-green-600" />
                <h3 className="text-lg font-bold text-green-700">
                  Compte-rendu d'intervention
                </h3>
              </div>
              <p className="text-gray-600 leading-relaxed mb-4">
                {incident.commentaire}
              </p>
              <p className="text-sm text-gray-500">
                Durée d'intervention : <span className="font-semibold text-gray-700">{incident.duree} minutes</span>
              </p>
            </div>
          )}

          {/* Formulaire de clôture si statut choisi = Terminé et pas encore clôturé */}
          {statut === "Terminé" && !cloture && incident.statut !== "Terminé" && (
            <div className="bg-white rounded-2xl shadow-sm p-6 border-2 border-orange-200">
              <div className="flex items-center gap-2 mb-5">
                <FaClipboardList className="text-red-600" />
                <h3 className="text-lg font-bold text-gray-800">
                  Compte-rendu d'intervention
                </h3>
              </div>

              <div className="flex flex-col gap-4">

                <div>
                  <label className="text-xs text-gray-400 mb-1 block">
                    Compte-rendu détaillé *
                  </label>
                  <textarea
                    rows={4}
                    value={commentaire}
                    onChange={(e) => setCommentaire(e.target.value)}
                    placeholder="Décrivez les actions menées, les outils utilisés, le problème exact constaté..."
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700 resize-none"
                  />
                </div>

                <div>
                  <label className="text-xs text-gray-400 mb-1 block">
                    Durée d'intervention (en minutes) *
                  </label>
                  <input
                    type="number"
                    value={duree}
                    onChange={(e) => setDuree(e.target.value)}
                    placeholder="Ex : 195"
                    className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                  />
                </div>

                {erreurCloture && (
                  <p className="text-red-600 text-sm">
                    Veuillez remplir le compte-rendu et la durée avant de valider.
                  </p>
                )}

                <button
                  onClick={handleCloture}
                  className="w-full py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition"
                >
                  Valider la clôture
                </button>

              </div>
            </div>
          )}

          {/* Confirmation après clôture */}
          {cloture && !incident.commentaire && (
            <div className="flex items-center gap-3 bg-green-50 border border-green-200 rounded-2xl p-5 text-green-700 font-semibold">
              <FaCheckCircle />
              Intervention clôturée. Le compte-rendu a été enregistré.
            </div>
          )}

        </div>

        {/* Colonne droite : sélection techniciens */}
        <div className="bg-white rounded-2xl shadow-sm p-6 flex flex-col">

          <h3 className="text-lg font-bold text-gray-800 mb-2">
            Sélectionner les techniciens
          </h3>

          <p className="text-gray-500 text-sm mb-5">
            Cochez les techniciens disponibles pour cette intervention.
          </p>

          <div className="flex flex-col gap-3 flex-1">
            {techniciens.map((tech) => (
              <label
                key={tech.id}
                className={`flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition ${
                  !tech.disponible || cloture
                    ? "opacity-40 cursor-not-allowed border-gray-100 bg-gray-50"
                    : selectionnes.includes(tech.id)
                    ? "border-red-600 bg-red-50"
                    : "border-gray-100 hover:border-red-200 hover:bg-red-50"
                }`}
              >
                <div className="flex items-center gap-3">
                  <input
                    type="checkbox"
                    disabled={!tech.disponible || cloture}
                    checked={selectionnes.includes(tech.id)}
                    onChange={() =>
                      tech.disponible && !cloture && toggleTechnicien(tech.id)
                    }
                    className="accent-red-700 w-4 h-4"
                  />
                  <div>
                    <p className="font-semibold text-gray-700">{tech.nom}</p>
                    <p className="text-xs text-gray-400">{tech.specialite}</p>
                  </div>
                </div>

                <span
                  className={`text-xs font-semibold px-3 py-1 rounded-full ${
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

          {affecte || cloture ? (
            <div className="mt-6 flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl p-4 text-green-700 font-semibold">
              <FaCheckCircle />
              {cloture && incident.statut === "Terminé"
                ? "Intervention déjà clôturée."
                : "Équipe affectée avec succès !"}
            </div>
          ) : (
            <button
              onClick={handleAffecter}
              disabled={selectionnes.length === 0}
              className={`mt-6 w-full flex items-center justify-center gap-3 py-3 rounded-xl font-semibold transition ${
                selectionnes.length === 0
                  ? "bg-gray-100 text-gray-400 cursor-not-allowed"
                  : "bg-red-700 text-white hover:bg-red-800"
              }`}
            >
              <FaTools />
              Affecter l'équipe ({selectionnes.length} technicien
              {selectionnes.length > 1 ? "s" : ""} sélectionné
              {selectionnes.length > 1 ? "s" : ""})
            </button>
          )}

        </div>

      </div>

    </div>
  );
}

export default IncidentDetails;