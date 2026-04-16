function Button({ text, className, onClick, type="button" }) {
  return (
    <button className={className} onClick={onClick} type={type}>
      {text}
    </button>
  );
}

export default Button;