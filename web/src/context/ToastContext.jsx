/* ---------------------------------
 * Componente Context Toast
 * ---------------------------------
 * Context para exibir uma mensagem
 * de status ao topo da tela.
 *
 */

import { createContext } from "preact";
import { useEffect, useState } from "preact/hooks";
import Toast from "@/components/Toast/Toast";

// Context API - Toast
export const ToastContext = createContext();

// Provedor do Toast
export default function ToastProvider({ children }) {
  const [showToastMessage, setShowToastMessage] = useState(false);
  const [message, setMessage] = useState("");
  const [variant, setVariant] = useState("success");

  function setToastMessage(message, variantStatus = null) {
    setMessage(message);
    setVariant(!variantStatus ? variant : variantStatus.toLowerCase());
    setShowToastMessage(true);
  }

  useEffect(() => {
    const timeout = setTimeout(() => {
        setShowToastMessage(false);
      }, 3400);

    return () => {
      clearTimeout(timeout);
    };
  });

  return (
    <ToastContext.Provider value={setToastMessage}>
      {showToastMessage && (
        <Toast show={showToastMessage} variant={variant}>
          {message}
        </Toast>
      )}
      {children}
    </ToastContext.Provider>
  );
}
