import { FaUser, FaEnvelope, FaPhone, FaEdit } from "react-icons/fa";

function Profile() {
  return (
    <div>

      {/* Titre */}
      <div className="mb-8">

        <h2 className="text-3xl font-bold text-gray-800">
          Mon profil
        </h2>

        <p className="text-gray-500 mt-2">
          Consultez et modifiez vos informations personnelles.
        </p>

      </div>

      {/* Carte profil */}
      <div className="bg-white rounded-2xl shadow-sm p-8">

        <div className="flex items-center gap-6">

          <div className="w-24 h-24 rounded-full bg-red-700 text-white flex items-center justify-center text-4xl font-bold">
            A
          </div>

          <div>

            <h3 className="text-2xl font-bold">
              Ariane
            </h3>

            <p className="text-gray-500">
              Client GridAlert
            </p>

          </div>

        </div>

        <div className="grid grid-cols-2 gap-6 mt-10">

          <div>

            <label className="font-medium">
              Nom complet
            </label>

            <div className="mt-2 flex items-center border rounded-xl px-4 py-3">

              <FaUser className="text-red-700 mr-3" />

              <input
                type="text"
                value="Ariane"
                readOnly
                className="w-full outline-none"
              />

            </div>

          </div>

          <div>

            <label className="font-medium">
              Adresse e-mail
            </label>

            <div className="mt-2 flex items-center border rounded-xl px-4 py-3">

              <FaEnvelope className="text-red-700 mr-3" />

              <input
                type="text"
                value="ariane@email.com"
                readOnly
                className="w-full outline-none"
              />

            </div>

          </div>

          <div>

            <label className="font-medium">
              Téléphone
            </label>

            <div className="mt-2 flex items-center border rounded-xl px-4 py-3">

              <FaPhone className="text-red-700 mr-3" />

              <input
                type="text"
                value="+229 01 00 00 00 00"
                readOnly
                className="w-full outline-none"
              />

            </div>

          </div>

        </div>

        <button className="mt-10 bg-red-700 text-white px-6 py-3 rounded-xl hover:bg-red-800 flex items-center gap-2">

          <FaEdit />

          Modifier mon profil

        </button>

      </div>

    </div>
  );
}

export default Profile;