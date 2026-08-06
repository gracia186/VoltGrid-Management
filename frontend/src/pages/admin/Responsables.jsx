import { useState } from "react";
import { FaSearch, FaPlus, FaTrash, FaTimes } from "react-icons/fa";

const responsablesInitiaux = [
  {
    id: 1,
    nom: "Mensah",
    prenom: "Kofi",
    email: "kofi.mensah@gridalert.bj",
    telephone: "+229 97 45 23 11",
    matricule: "RT-2023-014",
    specialite: "Réseaux électriques",
    disponibilite: false,
  },
  {
    id: 2,
    nom: "Atindéhou",
    prenom: "Didier",
    email: "didier.atindehou@gridalert.bj",
    telephone: "+229 96 12 34 57",
    matricule: "RT-2022-008",
    specialite: "Haute tension",
    disponibilite: true,
  },
  {
    id: 3,
    nom: "Gbaguidi",
    prenom: "Sylvain",
    email: "sylvain.gbaguidi@gridalert.bj",
    telephone: "+229 61 89 44 23",
    matricule: "RT-2023-021",
    specialite: "Maintenance transformateur",
    disponibilite: false,
  },
];

const specialites = [
  "Réseaux électriques",
  "Haute tension",
  "Basse tension",
  "Maintenance transformateur",
];

function Responsables() {
  const [responsables, setResponsables] = useState(responsablesInitiaux);
  const [search, setSearch] = useState("");
  const [showModal, setShowModal] = useState(false);
  const [form, setForm] = useState({
    nom: "",
    prenom: "",
    email: "",
    telephone: "",
    matricule: "",
    specialite: specialites[0],
  });

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleAjouter = () => {
    if (!form.nom || !form.prenom || !form.email || !form.matricule) return;
    const nouveau = {
      id: responsables.length + 1,
      ...form,
      disponibilite: true,
    };
    setResponsables([...responsables, nouveau]);
    setForm({
      nom: "",
      prenom: "",
      email: "",
      telephone: "",
      matricule: "",
      specialite: specialites[0],
    });
    setShowModal(false);
  };

  const handleSupprimer = (id) => {
    setResponsables(responsables.filter((r) => r.id !== id));
  };

  const responsablesFiltres = responsables.filter(
    (r) =>
      r.nom.toLowerCase().includes(search.toLowerCase()) ||
      r.prenom.toLowerCase().includes(search.toLowerCase()) ||
      r.matricule.toLowerCase().includes(search.toLowerCase())
  );

  return (
    <div>

      <div className="flex items-center justify-between">
        <div>
          <h2 className="text-3xl font-bold text-gray-800">
            Responsables techniques
          </h2>
          <p className="text-gray-500 mt-2">
            Gérez les responsables ayant accès à la plateforme.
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

      <div className="flex items-center gap-2 bg-white rounded-xl shadow-sm px-4 py-3 mt-8 max-w-lg">
        <FaSearch className="text-gray-400" />
        <input
          type="text"
          placeholder="Rechercher par nom ou matricule..."
          className="outline-none w-full text-gray-700"
          value={search}
          onChange={(e) => setSearch(e.target.value)}
        />
      </div>

      <div className="bg-white rounded-2xl shadow-sm mt-6 p-6">

        <table className="w-full">

          <thead>
            <tr className="border-b">
              <th className="text-left py-3 text-gray-500 font-medium">Nom</th>
              <th className="text-left py-3 text-gray-500 font-medium">Email</th>
              <th className="text-left py-3 text-gray-500 font-medium">Téléphone</th>
              <th className="text-left py-3 text-gray-500 font-medium">Matricule</th>
              <th className="text-left py-3 text-gray-500 font-medium">Spécialité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Disponibilité</th>
              <th className="text-left py-3 text-gray-500 font-medium">Action</th>
            </tr>
          </thead>

          <tbody>
            {responsablesFiltres.length === 0 ? (
              <tr>
                <td colSpan="7" className="text-center py-10 text-gray-400">
                  Aucun responsable trouvé.
                </td>
              </tr>
            ) : (
              responsablesFiltres.map((r) => (
                <tr
                  key={r.id}
                  className="border-b last:border-0 hover:bg-gray-50 transition"
                >

                  <td className="py-4 font-semibold text-gray-700">
                    {r.prenom} {r.nom}
                  </td>

                  <td className="text-gray-600">{r.email}</td>

                  <td className="text-gray-600">{r.telephone}</td>

                  <td className="text-gray-600">{r.matricule}</td>

                  <td className="text-gray-600">{r.specialite}</td>

                  <td>
                    <span
                      className={`text-xs font-semibold px-3 py-1 rounded-full ${
                        r.disponibilite
                          ? "bg-green-100 text-green-600"
                          : "bg-orange-100 text-orange-600"
                      }`}
                    >
                      {r.disponibilite ? "Disponible" : "En intervention"}
                    </span>
                  </td>

                  <td>
                    <button
                      onClick={() => handleSupprimer(r.id)}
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

      {/* Modal ajout */}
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
              Ajouter un responsable technique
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
                <label className="text-xs text-gray-400 mb-1 block">Email</label>
                <input
                  name="email"
                  value={form.email}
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

              <div>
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
              Ajouter le responsable
            </button>

          </div>
        </div>
      )}

    </div>
  );
}

export default Responsables;