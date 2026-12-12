/* ---------------------------------
 * Navbar da aplicação
 * ---------------------------------
 * Layout onde se exibe algumas
 * informações de ações do topo da
 * página.
 *
 */

import Logo from "/images/logo.svg";

import "./Navbar.css";

export function Navbar() {
  return (
    <header className="navbar">
      <div className="navbar__logo">
        <img src={Logo} alt="Logo" />
      </div>

      {/* <div className="navbar__items">
        <nav></nav>
        <nav></nav>
        <nav></nav>
      </div>*/}

      <div className="navbar__actions">

        <div className="darkmode__opt">
          <span>🌙 Dark mode</span>

          <label className="toggle">
            <input
              type="checkbox"
              className="toggle-input"
              aria-label="Ativar opção"
            />
            <span className="toggle-slider"></span>
          </label>
        </div>

      </div>
    </header>
  );
}
