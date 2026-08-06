import { useState } from "react";
import { FaSearch, FaPlus, FaTrash, FaTimes } from "react-icons/fa";

const techniciensInitiaux = [
  {
    id: 1,
    nom: "Amoussou",
    prenom: "Brice",
    telephone: "+229 97 23 45 61",
    matricule: "TEC-2022-003",
    specialite: "Électricité haute tension",
    disponibilite: true,
  },
  {
    id: 2,
    nom: "Houénou",
    prenom: "Gilles",
    telephone: "+229 96 78 34 12",
    matricule: "TEC-2021-017",
    specialite: "Réseaux électriques",
    disponibilite: true,
  },
  {
    id: 3,
    nom: "Kpodékon",
    prenom: "Serge",
    telephone: "+229 61 45 89 23",
    matricule: "TEC-2023-009",
    specialite: "Maintenance transformateur",
    disponibilite: false,
  },
  {
    id: 4,
    nom: "Agbantou",
    prenom: "Théodore",
    telephone: "+229 95 12 67 44",
    matricule: "TEC-2022-011",
    specialite: "Électricité basse tension",
    disponibilite: false,
  },
  {
    id: 5,
    nom: "Dansou",
    prenom: "Aurèle",
    telephone: "+229 64 34 78 90",
    matricule: "TEC-2023-015",
    specialite: "Réseaux électriques",
    disponibilite: true,
  },
  {
    id: 6,
    nom: "Zinsou",
    prenom: "Franck",
    telephone: "+229 97 56 23 81",
    matricule: "TEC-2021-006",
    specialite: "Maintenance transformateur",
    disponibilite: false,
  },
];

const specialites = [
  "Électricité haute tension",
  "Électricité basse tension",
  "Réseaux électriques",
  "Maintenance transformateur",
];

function Technicians() {
  const [techniciens, setTechniciens] = useState(techniciensInitiaux);
  const [search, setSearch] = useState("");
  const [filtre, setFiltre] = useState("Tous");
  const [showModal, setShowModal] = useState(false);
  const [form, setForm] = useState({
    nom: "",
    prenom: "",
    telephone: "",
    matricule: "",
    specialite: specialites[0],
  });

  const filtres = ["Tous", "Disponible", "Indisponible"];

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleAjouter = () => {
    if (!form.nom || !form.prenom || !form.matricule) return;
    setTechniciens([
      ...techniciens,
      { id: techniciens.length + 1, ...form, disponibilite: true },
    ]);
    setForm({ nom: "", prenom: "", telephone: "", matricule: "", specialite: specialites[0] });
    setShowModal(false);
  };

  const handleSupprimer = (id) => {
    setTechniciens(techniciens.filter((t) => t.id !== id));
  };

  const techniciensFiltres = techniciens.filter((t) => {
    const matchSearch =
      t.nom.toLowerCase().includes(search.toLowerCase()) ||
      t.prenom.toLowerCase().includes(search.toLowerCase()) ||
      t.matricule.toLowerCase().includes(search.toLowerCase());
    const matchFiltre =
      filtre === "Tous" ||
      (filtre === "Disponible" && t.disponibilite) ||
      (filtre === "Indisponible" && !t.disponibilite);
    return matchSearch && matchFiltre;
  });

  return (
    <div>

      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-3xl font-bold text-gray-800">
            Gestion des techniciens
          </h2>
          <p className="text-gray-500 mt-2">
            Liste des techniciens disponibles pour les interventions.
          </p>
        </div>

        <button
          onClick={() => setShowModal(true)}
          className="flex items-center gap-2 bg-red-700 text-white px-5 py-3 rounded-xl font-semibold hover:bg-red-800 transition"
        >
          <FaPlus />
          Ajouter
        </button>
      </div>

      <div className="flex items-center gap-4 mt-8">

        <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 flex-1">
          <FaSearch className="text-gray-400" />
          <input
            type="text"
            placeholder="Rechercher par nom ou matricule..."
            className="outline-none w-full text-gray-700"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />
        </div>

        <div className="flex gap-2">
          {filtres.map((f) => (
            <button
              key={f}
              onClick={() => setFiltre(f)}
              className={`px-4 py-2 rounded-xl text-sm font-medium transition ${
                filtre === f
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
              <th className="text-left py-3 text-gray-500 font-medium">Nom</th>
              <th className="text-left py-3 text-gray-500 font-medium">Téléphone</th>
              <th className="text-left py-3 text-gray-500 font-medium">Matricule</th>
              <th className="text-left py-3 text-gray-500 font-medium">Spécialité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Disponibilité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Action</th>
            </tr>
          </thead>

          <tbody>
            {techniciensFiltres.length === 0 ? (
              <tr>
                <td colSpan="6" className="text-center py-10 text-gray-400">
                  Aucun technicien trouvé.
                </td>
              </tr>
            ) : (
              techniciensFiltres.map((t) => (
                <tr key={t.id} className="border-b last:border-0 hover:bg-gray-50 transition">

                  <td className="py-4 font-semibold text-gray-700">
                    {t.prenom} {t.nom}
                  </td>

                  <td className="text-gray-600">{t.telephone}</td>

                  <td className="text-gray-600">{t.matricule}</td>

                  <td className="text-gray-600">{t.specialite}</td>

                  <td>
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full ${
                      t.disponibilite
                        ? "bg-green-100 text-green-600"
                        : "bg-orange-100 text-orange-600"
                    }`}>
                      {t.disponibilite ? "Disponible" : "En intervention"}
                    </span>
                  </td>

                  <td>
                    <button
                      onClick={() => handleSupprimer(t.id)}
                      className="flex items-center gap-2 text-sm text-red-600 hover:text-red-800 font-medium transition"
                    >
                      <FaTrash />
                      Supprimer
                    </button>
                  </td>

                </tr>
              ))
            )}
          </tbody>

        </table>

      </div>

      {showModal && (
        <div className="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
          <div className="bg-white rounded-2xl shadow-xl w-full max-w-lg p-8 relative">

            <button
              onClick={() => setShowModal(false)}
              className="absolute top-4 right-4 text-gray-400 hover:text-red-700 text-xl"
            >
              <FaTimes />
            </button>

            <h3 className="text-xl font-bold text-gray-800 mb-6">
              Ajouter un technicien
            </h3>

            <div className="grid grid-cols-2 gap-4">

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Nom</label>
                <input
                  name="nom"
                  value={form.nom}
                  onChange={handleChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Prénom</label>
                <input
                  name="prenom"
                  value={form.prenom}
                  onChange={handleChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Téléphone</label>
                <input
                  name="telephone"
                  value={form.telephone}
                  onChange={handleChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Matricule</label>
                <input
                  name="matricule"
                  value={form.matricule}
                  onChange={handleChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                />
              </div>

              <div className="col-span-2">
                <label className="text-xs text-gray-400 mb-1 block">Spécialité</label>
                <select
                  name="specialite"
                  value={form.specialite}
                  onChange={handleChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 outline-none focus:border-red-600 transition text-gray-700"
                >
                  {specialites.map((s) => (
                    <option key={s} value={s}>{s}</option>
                  ))}
                </select>
              </div>

            </div>

            <button
              onClick={handleAjouter}
              className="mt-6 w-full py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition"
            >
              Ajouter le technicien
            </button>

          </div>
        </div>
      )}

    </div>
  );
}

export default Technicians;