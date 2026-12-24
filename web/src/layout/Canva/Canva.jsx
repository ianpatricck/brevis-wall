/* ---------------------------------
 * Componente layout Canva
 * ---------------------------------
 * Layout onde é possível interagir
 * com os cards e tarefas de cada
 * quadro criada e atualizado.
 *
 */

import "./Canva.css";
import { move } from "@dnd-kit/helpers";
import { DragDropProvider } from "@dnd-kit/react";
import { useContext, useEffect, useRef, useState } from "preact/hooks";
import Card from "@/components/Card/Card";
import Task from "@/components/Task/Task";
import { Button } from "@/components/Button/Button";
import { ModalContext } from "@/context/ModalContext";
import { BoardsContext } from "@/context/BoardsContext";

export default function Canva({ board, cards }) {
  const setModal = useContext(ModalContext);
  const { cardsIndex, cardItems, setCardItems } = useContext(BoardsContext);

  const [indexes, setIndexes] = useState({});
  const canvaRef = useRef(null);

  // Atualiza os cards assim que os boards são carregados
  useEffect(() => {
    setCardItems(cards);

    let filteredIndexes = Object.entries(cardsIndex).filter(([key, value]) => {
      if (cards[key]) return [key, value];
    });

    filteredIndexes = Object.fromEntries(filteredIndexes);
    setIndexes(filteredIndexes);

  }, [cards]);

  // Atualiza sempre que se cria/modifica um card
  // a partir do modal
  useEffect(() => {

    let filteredIndexes = Object.entries(cardsIndex).filter(([key, value]) => {
      if (cardItems[key]) return [key, value];
    });

    filteredIndexes = Object.fromEntries(filteredIndexes);
    setIndexes(filteredIndexes);

  }, [cardItems]);

  useEffect(() => {
    const canva = canvaRef.current;

    if (!canva) return;

    const handleWheel = (event) => {
      event.preventDefault();
      canva.scrollLeft += event.deltaY;
    };

    canva.addEventListener("wheel", handleWheel, { passive: false });

    return () => {
      canva.removeEventListener("wheel", handleWheel);
    };
  }, []);

  return (
    <DragDropProvider
      onDragOver={(event) => {
        const { source } = event.operation;
        if (source?.type == "column") return;
        setCardItems((cards) => move(cards, event));
      }}
    >
      <main className="canva" ref={canvaRef}>
        {Object.keys(cardItems).length ? (
          <>
            {Object.entries(indexes).map(([key, value]) => (
              <Card key={key} id={key} name={value} setCardItems={setCardItems}>
                {(cardItems[key] && cardItems[key].length != 0) ? cardItems[key].map((item) => (
                      <Task
                        key={item.id}
                        id={item.id}
                        index={item.id}
                        column={key}
                        name={item.name}
                        onClick={() => setModal(true, "EDIT_TASK", {
                          taskId: item.id,
                          setCardItems: setCardItems
                        })}
                      />
                    ))
                  : (
                    <div className="task-not-found">
                      <span>There is no task yet</span>
                    </div>
                  )}

                <div className="add-task">
                  <Button
                    variant="blue--transparent"
                    style={{
                      padding: 4,
                      fontSize: 14,
                      letterSpacing: "2px",
                      display: "flex"
                    }}
                    onClick={() => setModal(true, "CREATE_TASK", {
                      boardId: board.id,
                      cardId: Number(key),
                      setCardItems: setCardItems,
                    })}
                  ><b>+</b>&nbsp;New task</Button>
                </div>

              </Card>
            ))}
          </>
        ) : (
          <div className="card-not-found">
            <h2>This board does not have any card</h2>
            <Button
              variant="blue"
              onClick={() =>
                setModal(true, "CREATE_CARD", {
                  boardId: board.id,
                  setCardItems: setCardItems
                })
              }
            >
              Create card
            </Button>
          </div>
        )}
      </main>
    </DragDropProvider>
  );
}
