import { IconContext } from "react-icons";

function FeatureCard({ icon, title, description }) {
  return (
    <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg transition">

      <IconContext.Provider
        value={{
          size: "30px",
          className: "text-red-700",
        }}
      >
        {icon}
      </IconContext.Provider>

      <h3 className="mt-5 text-xl font-bold text-gray-900">
        {title}
      </h3>

      <p className="mt-3 text-gray-600 leading-7">
        {description}
      </p>

    </div>
  );
}

export default FeatureCard;