/* ---------------------------------
 * Componente principal <App />
 * ---------------------------------
 * Arquivo que serve como local onde
 * algumas definições como modal e rotas
 * são implementadas.
 *
 */

import "./App.css";
import { LocationProvider, ErrorBoundary, Router, Route } from "preact-iso";
import { Dashboard } from "@/pages/Dashboard/Dashboard";
import { NotFound } from "@/pages/NotFound/NotFound";
import { Footer } from "@/layout/Footer/Footer";
import { Navbar } from "@/layout/Navbar/Navbar";
import ModalProvider from "@/context/ModalContext";
import ToastProvider from "@/context/ToastContext";
import BoardsProvider from "@/context/BoardsContext";

export function App() {
  return (
    <BoardsProvider>
      <ToastProvider>
        <ModalProvider>
          <Navbar />
          <LocationProvider>
            <ErrorBoundary>
              <Router>
                <Route path="/" component={Dashboard} />
                <NotFound default />
              </Router>
            </ErrorBoundary>

            <Footer />
          </LocationProvider>
        </ModalProvider>
      </ToastProvider>
    </BoardsProvider>
  );
}
