/* ---------------------------------
 * Página de dashboard
 * ---------------------------------
 * Página onde se exibe os componentes
 * principais do projeto como todas as
 * tasks, cards e boards.
 *
 */

import "./Dashboard.css";
import NewIcon from "/images/new.svg";
import BoardIcon from "/images/board.svg";
import { Button } from "@/components/Button/Button";
import Canva from "@/layout/Canva/Canva";
import { useContext, useEffect } from "preact/hooks";
import { ModalContext } from "@/context/ModalContext";
import { getBoards } from "@/services/boards/getBoards";
import { BoardsContext } from "@/context/BoardsContext";
import EditIcon from "/images/edit.svg";

export function Dashboard() {
  const setModal = useContext(ModalContext);

  const {
    updatedBoards,
    setUpdatedBoards,
    selectedBoard,
    setSelectedBoard,
    setCardItems,
  } = useContext(BoardsContext);

  useEffect(async () => {
    let boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

    return () => {
      boardsResponse = null;
    };
  }, []);

  const chooseBoard = (id) => {
    const board = updatedBoards.find((item) => item.id == id);
    setSelectedBoard(board);
  };

  return (
    <>
      <main className="dashboard">
        <aside className="dashboard_sidebar">
          <div className="actions">
            <Button onClick={() => setModal(true, "CREATE_BOARD")}>
              <img src={NewIcon} style={{ marginRight: 5 }} />
              Create board
            </Button>
          </div>

          <div className="boards">
            {updatedBoards.map((board) => (
              <span
                className="board__item"
                key={board.id}
                onClick={() => chooseBoard(board.id)}
              >
                <img src={BoardIcon} />
                <p>{board.name}</p>
              </span>
            ))}
          </div>
        </aside>

        <section className="dashboard_content">
          <header className="content__navbar">
            <span className={selectedBoard == null && "unselected"}>
              {selectedBoard?.name ?? "Select a board"}
            </span>

            {selectedBoard && (
              <nav className="content__navbar__action">
                <img
                  className="board__edit"
                  src={EditIcon}
                  onClick={() => setModal(true, "EDIT_BOARD", {
                    boardId: selectedBoard.id
                  })}
                />

                <Button
                  onClick={() => setModal(true, "CREATE_CARD", {
                    boardId: selectedBoard.id,
                    setCardItems: setCardItems,
                  })}
                >
                  <img src={NewIcon} style={{ marginRight: 5 }} />
                  Create card
                </Button>

              </nav>
            )}
          </header>

          {selectedBoard == null ? (
            <main className="content--unselected">
              <h2>Board not selected</h2>
            </main>
          ) : (
            <Canva board={selectedBoard} cards={selectedBoard.cards} />
          )}
        </section>
      </main>
    </>
  );
}
