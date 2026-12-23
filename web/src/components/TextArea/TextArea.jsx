/* ---------------------------------
 * Componente TaxtArea padrão
 * ---------------------------------
 *
 */

import "./TextArea.css";

export function TextArea({ value, ...rest }) {
  return (
    <textarea
      className="textarea"
      placeholder="Description details..."
      {...rest}
    >
      {value}
    </textarea>
  );
}
