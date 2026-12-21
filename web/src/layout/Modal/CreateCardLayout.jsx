/* ---------------------------------
 * Layout para criar um card
 * ---------------------------------
 * Formulário para registrar um novo
 * card dentro do quadro selecionado.
 *
 */

import "./CreateCardLayout.css";
import { TextField } from "@/components/TextField/TextField";
import { Button } from "@/components/Button/Button";
import { useContext, useState } from "preact/hooks";
import { ToastContext } from "@/context/ToastContext";
import { createCard } from "@/services/cards/createCard";
import { ModalContext } from "@/context/ModalContext";
import { getBoards } from "@/services/boards/getBoards";
import { BoardsContext } from "@/context/BoardsContext";

export function CreateCardLayout(props) {
  const [name, setName] = useState("");
  const setToastMessage = useContext(ToastContext);
  const { setUpdatedBoards } = useContext(BoardsContext);

  const setModal = useContext(ModalContext);

  async function createCardSubmit(e) {
    e.preventDefault();
    const { boardId, setCardItems } = props;

    if (!name.trim().length) {
      setToastMessage("Fields cannot be empty!", "DANGER");
      return;
    }

    const payload = {
      name: name,
      hex_bgcolor: "#000000",
      board: boardId
    };

    const response = await createCard(payload);

    if (response.status != 201) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

    const boardSelected = boardsResponse.find(board => board.id == boardId);
    setCardItems(boardSelected.cards);
  }

  return (
    <form className="new-card" method="POST" onSubmit={createCardSubmit}>
      <h2>Create a new card</h2>

      <TextField
        type="text"
        name="name"
        label="Name"
        placeholder="New name"
        onChange={(e) => setName(e.target.value)}
      />

      <Button type="submit" variant="blue">
        Create
      </Button>
    </form>
  );
}
