import { useState } from "react";
import { FaSearch, FaFilter, FaEye } from "react-icons/fa";

const incidentsData = [
  {
    id: "INC-011",
    titre: "Panne secteur",
    client: "Ariane Zossoungbo",
    numero_abonne: "SBEE-2024-001",
    quartier: "Akpakpa",
    type: "Panne",
    priorite: "Haute",
    statut: "En attente",
    responsable: null,
    date: "28/07/2026",
  },
  {
    id: "INC-010",
    titre: "Court-circuit poteau",
    client: "Pascal Dossou",
    numero_abonne: "SBEE-2024-004",
    quartier: "Godomey",
    type: "Panne",
    priorite: "Haute",
    statut: "En cours",
    responsable: "Kofi Mensah",
    date: "27/07/2026",
  },
  {
    id: "INC-009",
    titre: "Coupure intermittente",
    client: "Fatou Bello",
    numero_abonne: "SBEE-2024-005",
    quartier: "Zogbo",
    type: "Coupure",
    priorite: "Moyenne",
    statut: "En cours",
    responsable: "Sylvain Gbaguidi",
    date: "26/07/2026",
  },
  {
    id: "INC-008",
    titre: "Poteau incliné",
    client: "Roméo Tchéou",
    numero_abonne: "SBEE-2024-006",
    quartier: "Gbégamey",
    type: "Anomalie",
    priorite: "Moyenne",
    statut: "Terminé",
    responsable: "Didier Atindéhou",
    date: "25/07/2026",
  },
  {
    id: "INC-007",
    titre: "Transformateur défaillant",
    client: "Mariette Hounsou",
    numero_abonne: "SBEE-2024-003",
    quartier: "Fidjrossè",
    type: "Panne",
    priorite: "Haute",
    statut: "Terminé",
    responsable: "Kofi Mensah",
    date: "24/07/2026",
  },
  {
    id: "INC-006",
    titre: "Câbles dénudés",
    client: "Lionel Agbodé",
    numero_abonne: "SBEE-2024-002",
    quartier: "Cadjèhoun",
    type: "Anomalie",
    priorite: "Basse",
    statut: "En attente",
    responsable: null,
    date: "23/07/2026",
  },
];

const responsables = [
  "Kofi Mensah",
  "Didier Atindéhou",
  "Sylvain Gbaguidi",
];

const statutColor = {
  "En attente": "bg-gray-100 text-gray-600",
  "En cours": "bg-orange-100 text-orange-600",
  Terminé: "bg-green-100 text-green-600",
};

const prioriteColor = {
  Haute: "bg-red-100 text-red-600",
  Moyenne: "bg-yellow-100 text-yellow-600",
  Basse: "bg-blue-100 text-blue-600",
};

function Incidents() {
  const [incidents, setIncidents] = useState(incidentsData);
  const [search, setSearch] = useState("");
  const [filtreStatut, setFiltreStatut] = useState("Tous");
  const [incidentSelectionne, setIncidentSelectionne] = useState(null);
  const [responsableChoisi, setResponsableChoisi] = useState("");

  const filtres = ["Tous", "En attente", "En cours", "Terminé"];

  const incidentsFiltres = incidents.filter((inc) => {
    const matchSearch =
      inc.id.toLowerCase().includes(search.toLowerCase()) ||
      inc.quartier.toLowerCase().includes(search.toLowerCase()) ||
      inc.client.toLowerCase().includes(search.toLowerCase());
    const matchStatut =
      filtreStatut === "Tous" || inc.statut === filtreStatut;
    return matchSearch && matchStatut;
  });

  const handleAffecter = () => {
    if (!responsableChoisi || !incidentSelectionne) return;
    setIncidents((prev) =>
      prev.map((inc) =>
        inc.id === incidentSelectionne.id
          ? { ...inc, responsable: responsableChoisi, statut: "En cours" }
          : inc
      )
    );
    setIncidentSelectionne(null);
    setResponsableChoisi("");
  };

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">
        Incidents signalés
      </h2>

      <p className="text-gray-500 mt-2">
        Consultez et affectez les incidents à un responsable technique.
      </p>

      <div className="flex items-center gap-4 mt-8">

        <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 flex-1">
          <FaSearch className="text-gray-400" />
          <input
            type="text"
            placeholder="Rechercher par ID, quartier ou client..."
            className="outline-none w-full text-gray-700"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />
        </div>

        <div className="flex items-center gap-2">
          <FaFilter className="text-gray-400" />
          {filtres.map((f) => (
            <button
              key={f}
              onClick={() => setFiltreStatut(f)}
              className={`px-4 py-2 rounded-xl text-sm font-medium transition ${
                filtreStatut === f
                  ? "bg-red-700 text-white"
                  : "bg-white text-gray-600 hover:bg-red-50"
              }`}
            >
              {f}
            </button>
          ))}
        </div>

      </div>

      <div className="bg-white rounded-2xl shadow-sm mt-6 p-6">

        <table className="w-full">

          <thead>
            <tr className="border-b">
              <th className="text-left py-3 text-gray-500 font-medium">N°</th>
              <th className="text-left py-3 text-gray-500 font-medium">Titre</th>
              <th className="text-left py-3 text-gray-500 font-medium">Client</th>
              <th className="text-left py-3 text-gray-500 font-medium">Quartier</th>
              <th className="text-left py-3 text-gray-500 font-medium">Priorité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Statut</th>
              <th className="text-left py-3 text-gray-500 font-medium">Responsable</th>
              <th className="text-left py-3 text-gray-500 font-medium">Date</th>
              <th className="text-left py-3 text-gray-500 font-medium">Action</th>
            </tr>
          </thead>

          <tbody>
            {incidentsFiltres.length === 0 ? (
              <tr>
                <td colSpan="9" className="text-center py-10 text-gray-400">
                  Aucun incident trouvé.
                </td>
              </tr>
            ) : (
              incidentsFiltres.map((inc) => (
                <tr
                  key={inc.id}
                  className="border-b last:border-0 hover:bg-gray-50 transition"
                >

                  <td className="py-4 font-semibold text-gray-700">{inc.id}</td>

                  <td className="text-gray-600">{inc.titre}</td>

                  <td className="text-gray-600">{inc.client}</td>

                  <td className="text-gray-600">{inc.quartier}</td>

                  <td>
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${prioriteColor[inc.priorite]}`}>
                      {inc.priorite}
                    </span>
                  </td>

                  <td>
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${statutColor[inc.statut]}`}>
                      {inc.statut}
                    </span>
                  </td>

                  <td className="text-gray-600">
                    {inc.responsable || <span className="text-gray-300">—</span>}
                  </td>

                  <td className="text-gray-500">{inc.date}</td>

                  <td>
                    {inc.statut === "En attente" && (
                      <button
                        onClick={() => {
                          setIncidentSelectionne(inc);
                          setResponsableChoisi("");
                        }}
                        className="flex items-center gap-2 text-red-700 hover:text-red-900 font-medium text-sm transition"
                      >
                        <FaEye />
                        Affecter
                      </button>
                    )}
                  </td>

                </tr>
              ))
            )}
          </tbody>

        </table>

      </div>

      {/* Modal affectation */}
      {incidentSelectionne && (
        <div className="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
          <div className="bg-white rounded-2xl shadow-xl w-full max-w-md p-8 relative">

            <button
              onClick={() => setIncidentSelectionne(null)}
              className="absolute top-4 right-4 text-gray-400 hover:text-red-700 text-xl font-bold"
            >
              ✕
            </button>

            <h3 className="text-xl font-bold text-gray-800 mb-2">
              Affecter un responsable
            </h3>

            <p className="text-gray-500 text-sm mb-6">
              Incident {incidentSelectionne.id} — {incidentSelectionne.quartier}
            </p>

            <div className="bg-gray-50 rounded-xl p-4 mb-6 flex flex-col gap-2">
              <p className="text-sm text-gray-600">
                <span className="font-semibold">Client :</span> {incidentSelectionne.client}
              </p>
              <p className="text-sm text-gray-600">
                <span className="font-semibold">N° abonné :</span> {incidentSelectionne.numero_abonne}
              </p>
              <p className="text-sm text-gray-600">
                <span className="font-semibold">Type :</span> {incidentSelectionne.type}
              </p>
              <p className="text-sm text-gray-600">
                <span className="font-semibold">Priorité :</span> {incidentSelectionne.priorite}
              </p>
            </div>

            <label className="text-xs text-gray-400 mb-1 block">
              Choisir un responsable technique
            </label>

            <select
              value={responsableChoisi}
              onChange={(e) => setResponsableChoisi(e.target.value)}
              className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700 mb-6"
            >
              <option value="">-- Sélectionner --</option>
              {responsables.map((r) => (
                <option key={r} value={r}>{r}</option>
              ))}
            </select>

            <button
              onClick={handleAffecter}
              disabled={!responsableChoisi}
              className={`w-full py-3 rounded-xl font-semibold transition ${
                responsableChoisi
                  ? "bg-red-700 text-white hover:bg-red-800"
                  : "bg-gray-100 text-gray-400 cursor-not-allowed"
              }`}
            >
              Confirmer l'affectation
            </button>

          </div>
        </div>
      )}

    </div>
  );
}

export default Incidents;