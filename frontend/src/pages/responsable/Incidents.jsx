import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { FaSearch, FaFilter, FaEye } from "react-icons/fa";

const incidentsInitiaux = [
  {
    id: "INC-001",
    titre: "Panne générale",
    quartier: "Akpakpa",
    client: "Ariane Zossoungbo",
    numero_abonne: "SBEE-2024-001",
    type: "Panne",
    statut: "En attente",
    priorite: "Haute",
    date: "25/07/2026",
  },
  {
    id: "INC-002",
    titre: "Coupure de courant",
    quartier: "Cadjèhoun",
    client: "Lionel Agbodé",
    numero_abonne: "SBEE-2024-002",
    type: "Coupure",
    statut: "En cours",
    priorite: "Moyenne",
    date: "24/07/2026",
  },
  {
    id: "INC-003",
    titre: "Anomalie sur poteau",
    quartier: "Fidjrossè",
    client: "Mariette Hounsou",
    numero_abonne: "SBEE-2024-003",
    type: "Anomalie",
    statut: "Terminé",
    priorite: "Basse",
    date: "23/07/2026",
  },
  {
    id: "INC-004",
    titre: "Court-circuit",
    quartier: "Godomey",
    client: "Pascal Dossou",
    numero_abonne: "SBEE-2024-004",
    type: "Panne",
    statut: "En attente",
    priorite: "Haute",
    date: "22/07/2026",
  },
  {
    id: "INC-005",
    titre: "Coupure secteur",
    quartier: "Zogbo",
    client: "Fatou Bello",
    numero_abonne: "SBEE-2024-005",
    type: "Coupure",
    statut: "En cours",
    priorite: "Moyenne",
    date: "21/07/2026",
  },
  {
    id: "INC-006",
    titre: "Poteau incliné",
    quartier: "Gbégamey",
    client: "Roméo Tchéou",
    numero_abonne: "SBEE-2024-006",
    type: "Anomalie",
    statut: "Terminé",
    priorite: "Basse",
    date: "20/07/2026",
  },
];

const statutSelectColor = {
  "En attente": "bg-gray-100 text-gray-600 border-gray-300",
  "En cours": "bg-orange-100 text-orange-600 border-orange-300",
  Terminé: "bg-green-100 text-green-600 border-green-300",
};

const prioriteColor = {
  Haute: "bg-red-100 text-red-600",
  Moyenne: "bg-yellow-100 text-yellow-600",
  Basse: "bg-blue-100 text-blue-600",
};

function Incidents() {
  const navigate = useNavigate();
  const [incidents, setIncidents] = useState(incidentsInitiaux);
  const [search, setSearch] = useState("");
  const [filtreStatut, setFiltreStatut] = useState("Tous");

  const filtres = ["Tous", "En attente", "En cours", "Terminé"];

  const handleStatutChange = (id, nouveauStatut) => {
    setIncidents((prev) =>
      prev.map((inc) =>
        inc.id === id ? { ...inc, statut: nouveauStatut } : inc
      )
    );
  };

  const incidentsFiltres = incidents.filter((inc) => {
    const matchSearch =
      inc.quartier.toLowerCase().includes(search.toLowerCase()) ||
      inc.id.toLowerCase().includes(search.toLowerCase()) ||
      inc.client.toLowerCase().includes(search.toLowerCase());
    const matchStatut =
      filtreStatut === "Tous" || inc.statut === filtreStatut;
    return matchSearch && matchStatut;
  });

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">
        Incidents reçus
      </h2>

      <p className="text-gray-500 mt-2">
        Liste de tous les incidents signalés et affectés à votre équipe.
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
              <th className="text-left py-3 text-gray-500 font-medium">Type</th>
              <th className="text-left py-3 text-gray-500 font-medium">Priorité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Statut</th>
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

                  <td className="py-4 font-semibold text-gray-700">
                    {inc.id}
                  </td>

                  <td className="text-gray-600">{inc.titre}</td>

                  <td className="text-gray-600">{inc.client}</td>

                  <td className="text-gray-600">{inc.quartier}</td>

                  <td className="text-gray-600">{inc.type}</td>

                  <td>
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${prioriteColor[inc.priorite]}`}>
                      {inc.priorite}
                    </span>
                  </td>

                  <td>
                    {inc.statut === "Terminé" ? (
                      <span className="text-xs font-semibold px-3 py-1 rounded-full bg-green-100 text-green-600">
                        Terminé
                      </span>
                    ) : (
                      <select
                        value={inc.statut}
                        onChange={(e) => handleStatutChange(inc.id, e.target.value)}
                        className={`text-xs font-semibold px-3 py-1 rounded-full border outline-none cursor-pointer transition ${statutSelectColor[inc.statut]}`}
                      >
                        <option value="En attente">En attente</option>
                        <option value="En cours">En cours</option>
                        <option value="Terminé">Terminé</option>
                      </select>
                    )}
                  </td>

                  <td className="text-gray-500">{inc.date}</td>

                  <td>
                    <button
                      onClick={() => navigate(`/responsable/incidents/${inc.id}`)}
                      className="flex items-center gap-2 text-red-700 hover:text-red-900 font-medium transition"
                    >
                      <FaEye />
                      Voir
                    </button>
                  </td>

                </tr>
              ))
            )}
          </tbody>

        </table>

      </div>

    </div>
  );
}

export default Incidents;