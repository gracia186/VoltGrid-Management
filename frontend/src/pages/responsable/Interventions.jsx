import { useState } from "react";
import { FaSearch } from "react-icons/fa";

const interventionsInitiales = [
  {
    id: "INT-001",
    incident: "INC-001",
    quartier: "Akpakpa",
    techniciens: ["Brice Amoussou", "Gilles Houénou"],
    debut: "25/07/2026 08h30",
    fin: "25/07/2026 11h45",
    statut: "Terminé",
    duree: "3h15",
  },
  {
    id: "INT-002",
    incident: "INC-002",
    quartier: "Cadjèhoun",
    techniciens: ["Serge Kpodékon"],
    debut: "24/07/2026 10h00",
    fin: null,
    statut: "En cours",
    duree: null,
  },
  {
    id: "INT-003",
    incident: "INC-004",
    quartier: "Godomey",
    techniciens: ["Aurèle Dansou", "Brice Amoussou"],
    debut: "22/07/2026 14h15",
    fin: "22/07/2026 17h30",
    statut: "Terminé",
    duree: "3h15",
  },
  {
    id: "INT-004",
    incident: "INC-005",
    quartier: "Zogbo",
    techniciens: ["Gilles Houénou"],
    debut: "21/07/2026 09h00",
    fin: null,
    statut: "En cours",
    duree: null,
  },
  {
    id: "INT-005",
    incident: "INC-006",
    quartier: "Gbégamey",
    techniciens: ["Serge Kpodékon", "Aurèle Dansou"],
    debut: "20/07/2026 07h45",
    fin: "20/07/2026 10h20",
    statut: "Terminé",
    duree: "2h35",
  },
];

const statutSelectColor = {
  "En cours": "bg-orange-100 text-orange-600 border-orange-300",
  Terminé: "bg-green-100 text-green-600 border-green-300",
};

function Interventions() {
  const [interventions, setInterventions] = useState(interventionsInitiales);
  const [search, setSearch] = useState("");
  const [filtreStatut, setFiltreStatut] = useState("Tous");

  const filtres = ["Tous", "En cours", "Terminé"];

  const handleStatutChange = (id, nouveauStatut) => {
    setInterventions((prev) =>
      prev.map((int) =>
        int.id === id ? { ...int, statut: nouveauStatut } : int
      )
    );
  };

  const interventionsFiltrees = interventions.filter((int) => {
    const matchSearch =
      int.incident.toLowerCase().includes(search.toLowerCase()) ||
      int.quartier.toLowerCase().includes(search.toLowerCase()) ||
      int.techniciens.some((t) =>
        t.toLowerCase().includes(search.toLowerCase())
      );
    const matchStatut =
      filtreStatut === "Tous" || int.statut === filtreStatut;
    return matchSearch && matchStatut;
  });

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">Interventions</h2>

      <p className="text-gray-500 mt-2">
        Suivi de toutes les interventions menées sur le terrain.
      </p>

      <div className="flex items-center gap-4 mt-8">

        <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 flex-1">
          <FaSearch className="text-gray-400" />
          <input
            type="text"
            placeholder="Rechercher par incident, quartier ou technicien..."
            className="outline-none w-full text-gray-700"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />
        </div>

        <div className="flex gap-2">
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
              <th className="text-left py-3 text-gray-500 font-medium">Incident</th>
              <th className="text-left py-3 text-gray-500 font-medium">Quartier</th>
              <th className="text-left py-3 text-gray-500 font-medium">Techniciens</th>
              <th className="text-left py-3 text-gray-500 font-medium">Début</th>
              <th className="text-left py-3 text-gray-500 font-medium">Fin</th>
              <th className="text-left py-3 text-gray-500 font-medium">Durée</th>
              <th className="text-left py-3 text-gray-500 font-medium">Statut</th>
            </tr>
          </thead>

          <tbody>
            {interventionsFiltrees.length === 0 ? (
              <tr>
                <td colSpan="8" className="text-center py-10 text-gray-400">
                  Aucune intervention trouvée.
                </td>
              </tr>
            ) : (
              interventionsFiltrees.map((int) => (
                <tr
                  key={int.id}
                  className="border-b last:border-0 hover:bg-gray-50 transition"
                >

                  <td className="py-4 font-semibold text-gray-700">
                    {int.id}
                  </td>

                  <td className="text-gray-600">{int.incident}</td>

                  <td className="text-gray-600">{int.quartier}</td>

                  <td className="text-gray-600">
                    <div className="flex flex-col gap-1">
                      {int.techniciens.map((t, i) => (
                        <span key={i} className="text-sm">{t}</span>
                      ))}
                    </div>
                  </td>

                  <td className="text-gray-500 text-sm">{int.debut}</td>

                  <td className="text-gray-500 text-sm">
                    {int.fin || "—"}
                  </td>

                  <td className="text-gray-500 text-sm">
                    {int.duree || "En cours..."}
                  </td>

                  <td>
                    <select
                      value={int.statut}
                      onChange={(e) => handleStatutChange(int.id, e.target.value)}
                      className={`text-xs font-semibold px-3 py-1 rounded-full border outline-none cursor-pointer transition ${statutSelectColor[int.statut]}`}
                    >
                      <option value="En cours">En cours</option>
                      <option value="Terminé">Terminé</option>
                    </select>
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

export default Interventions;