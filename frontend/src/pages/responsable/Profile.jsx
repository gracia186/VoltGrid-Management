import { useState } from "react";
import { FaUser, FaEnvelope, FaPhone, FaIdCard, FaTools } from "react-icons/fa";

function Profile() {
  const [modif, setModif] = useState(false);
  const [form, setForm] = useState({
    nom: "Mensah",
    prenom: "Kofi",
    email: "kofi.mensah@gridalert.bj",
    telephone: "+229 97 45 23 11",
    matricule: "RT-2023-014",
    specialite: "Réseaux électriques",
  });

  const [mdp, setMdp] = useState({
    actuel: "",
    nouveau: "",
    confirmer: "",
  });

  const handleChange = (e) => {
    setForm({ ...form, [e.target.name]: e.target.value });
  };

  const handleMdpChange = (e) => {
    setMdp({ ...mdp, [e.target.name]: e.target.value });
  };

  return (
    <div>

      <h2 className="text-3xl font-bold text-gray-800">Mon profil</h2>
      <p className="text-gray-500 mt-2">
        Vos informations personnelles et paramètres de sécurité.
      </p>

      <div className="grid grid-cols-3 gap-6 mt-10">

        {/* Carte identité */}
        <div className="bg-white rounded-2xl shadow-sm p-6 flex flex-col items-center text-center">

          <div className="w-24 h-24 rounded-full bg-red-100 flex items-center justify-center text-red-700 text-4xl mb-4">
            <FaUser />
          </div>

          <h3 className="text-xl font-bold text-gray-800">
            {form.prenom} {form.nom}
          </h3>

          <p className="text-gray-500 text-sm mt-1">Responsable technique</p>

          <div className="mt-4 w-full border-t pt-4 flex flex-col gap-2 text-left">

            <div className="flex items-center gap-2 text-gray-600 text-sm">
              <FaIdCard className="text-red-600" />
              {form.matricule}
            </div>

            <div className="flex items-center gap-2 text-gray-600 text-sm">
              <FaTools className="text-red-600" />
              {form.specialite}
            </div>

            <div className="flex items-center gap-2 text-gray-600 text-sm">
              <FaEnvelope className="text-red-600" />
              {form.email}
            </div>

            <div className="flex items-center gap-2 text-gray-600 text-sm">
              <FaPhone className="text-red-600" />
              {form.telephone}
            </div>

          </div>

        </div>

        {/* Formulaire infos */}
        <div className="col-span-2 flex flex-col gap-6">

          <div className="bg-white rounded-2xl shadow-sm p-6">

            <div className="flex items-center justify-between mb-6">
              <h3 className="text-lg font-bold text-gray-800">
                Informations personnelles
              </h3>
              <button
                onClick={() => setModif(!modif)}
                className={`px-4 py-2 rounded-xl text-sm font-semibold transition ${
                  modif
                    ? "bg-gray-100 text-gray-600 hover:bg-gray-200"
                    : "bg-red-700 text-white hover:bg-red-800"
                }`}
              >
                {modif ? "Annuler" : "Modifier"}
              </button>
            </div>

            <div className="grid grid-cols-2 gap-4">

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Nom</label>
                <input
                  name="nom"
                  value={form.nom}
                  onChange={handleChange}
                  disabled={!modif}
                  className={`w-full px-4 py-3 rounded-xl border text-gray-700 outline-none transition ${
                    modif
                      ? "border-red-300 bg-white focus:border-red-600"
                      : "border-gray-100 bg-gray-50"
                  }`}
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Prénom</label>
                <input
                  name="prenom"
                  value={form.prenom}
                  onChange={handleChange}
                  disabled={!modif}
                  className={`w-full px-4 py-3 rounded-xl border text-gray-700 outline-none transition ${
                    modif
                      ? "border-red-300 bg-white focus:border-red-600"
                      : "border-gray-100 bg-gray-50"
                  }`}
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Email</label>
                <input
                  name="email"
                  value={form.email}
                  onChange={handleChange}
                  disabled={!modif}
                  className={`w-full px-4 py-3 rounded-xl border text-gray-700 outline-none transition ${
                    modif
                      ? "border-red-300 bg-white focus:border-red-600"
                      : "border-gray-100 bg-gray-50"
                  }`}
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Téléphone</label>
                <input
                  name="telephone"
                  value={form.telephone}
                  onChange={handleChange}
                  disabled={!modif}
                  className={`w-full px-4 py-3 rounded-xl border text-gray-700 outline-none transition ${
                    modif
                      ? "border-red-300 bg-white focus:border-red-600"
                      : "border-gray-100 bg-gray-50"
                  }`}
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Matricule</label>
                <input
                  name="matricule"
                  value={form.matricule}
                  disabled
                  className="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 text-gray-400 outline-none"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">Spécialité</label>
                <input
                  name="specialite"
                  value={form.specialite}
                  onChange={handleChange}
                  disabled={!modif}
                  className={`w-full px-4 py-3 rounded-xl border text-gray-700 outline-none transition ${
                    modif
                      ? "border-red-300 bg-white focus:border-red-600"
                      : "border-gray-100 bg-gray-50"
                  }`}
                />
              </div>

            </div>

            {modif && (
              <button className="mt-6 px-6 py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition">
                Enregistrer les modifications
              </button>
            )}

          </div>

          {/* Changement mot de passe */}
          <div className="bg-white rounded-2xl shadow-sm p-6">

            <h3 className="text-lg font-bold text-gray-800 mb-6">
              Changer le mot de passe
            </h3>

            <div className="flex flex-col gap-4">

              <div>
                <label className="text-xs text-gray-400 mb-1 block">
                  Mot de passe actuel
                </label>
                <input
                  type="password"
                  name="actuel"
                  value={mdp.actuel}
                  onChange={handleMdpChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-700 outline-none focus:border-red-600 transition"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">
                  Nouveau mot de passe
                </label>
                <input
                  type="password"
                  name="nouveau"
                  value={mdp.nouveau}
                  onChange={handleMdpChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-700 outline-none focus:border-red-600 transition"
                />
              </div>

              <div>
                <label className="text-xs text-gray-400 mb-1 block">
                  Confirmer le nouveau mot de passe
                </label>
                <input
                  type="password"
                  name="confirmer"
                  value={mdp.confirmer}
                  onChange={handleMdpChange}
                  className="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-700 outline-none focus:border-red-600 transition"
                />
              </div>

              <button className="w-full py-3 bg-red-700 text-white rounded-xl font-semibold hover:bg-red-800 transition">
                Mettre à jour le mot de passe
              </button>

            </div>

          </div>

        </div>

      </div>

    </div>
  );
}

export default Profile;