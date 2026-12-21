/* ---------------------------------
 * Componente de mensagem Toast
 * ---------------------------------
 *
 */

import "./Toast.css";

export default function Toast({ children, show, variant }) {

  const display   = `${ show ?'toast--show': ''}`;
  const color     = `toast--${variant}`
  const className = `toast ${display} ${color}`;

  return (
    <div className={className}>
      <span className="message">{children}</span>
    </div>
  );
}
