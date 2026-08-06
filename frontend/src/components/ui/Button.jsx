function Button({
  children,
  variant = "primary",
  type = "button",
  onClick,
}) {
  const styles = {
    primary:
      "bg-[#C62828] hover:bg-[#B71C1C] text-white",

    secondary:
      "border border-gray-300 bg-white hover:bg-gray-100 text-gray-800",

    light:
      "bg-white text-[#C62828] hover:bg-red-50",
  };

  return (
    <button
      type={type}
      onClick={onClick}
      className={`w-full px-6 py-3 rounded-xl font-semibold transition duration-300 ${styles[variant]}`}
    >
      {children}
    </button>
  );
}

export default Button;
