function Inp({ type, name, placeholder, value, onChange, required = false }) {
  return (
    <input
      type={type}
      name={name}
      placeholder={placeholder}
      value={value}
      onChange={onChange}
      required={required}
      className="form-input" // կարող ես ավելացնել CSS
    />
  );
}

export default Inp;