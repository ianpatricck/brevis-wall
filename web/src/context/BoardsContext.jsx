/* ---------------------------------
 * Componente Context de boards
 * ---------------------------------
 * Context para manter todos os
 * quadros atualizados.
 *
 */

import { createContext } from "preact";
import { useState } from "preact/hooks";
import adjustCardsFormat from "@/utils/adjustCardsFormat";

// Context API - Board
export const BoardsContext = createContext();

// Provedor dos Boards
export default function BoardsProvider({ children }) {
  const [updatedBoards, setBoards] = useState([]);
  const [cardsIndex, setCardsIndex] = useState(null);
  const [selectedBoard, setSelectedBoard] = useState(null);
  const [cardItems, setCardItems] = useState([]);

  function setUpdatedBoards(boardsResponse) {
    let cardsIndexMap = adjustCardsFormat(boardsResponse);

    setCardsIndex(cardsIndexMap);
    setBoards(boardsResponse);
  }

  return (
    <BoardsContext.Provider
      value={{
        updatedBoards,
        setUpdatedBoards,
        cardsIndex,
        setCardsIndex,
        selectedBoard,
        setSelectedBoard,
        cardItems,
        setCardItems
      }}
    >
      {children}
    </BoardsContext.Provider>
  );
}
