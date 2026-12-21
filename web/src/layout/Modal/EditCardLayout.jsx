/* ---------------------------------
 * Layout para editar um card
 * ---------------------------------
 * Formulário EditCardLayout para
 * editar propriedades do card ou
 * excluir.
 *
 */

import "./EditCardLayout.css";
import { TextField } from "@/components/TextField/TextField";
import { Button } from "@/components/Button/Button";
import { useContext, useState } from "preact/hooks";
import { deleteCard } from "@/services/cards/deleteCard";
import { ToastContext } from "@/context/ToastContext";
import { BoardsContext } from "@/context/BoardsContext";
import { ModalContext } from "@/context/ModalContext";
import { getBoards } from "@/services/boards/getBoards";

export function EditCardLayout(props) {
  const [deleteAction, setDeleteAction] = useState(false);
  const setToastMessage = useContext(ToastContext);
  const { setUpdatedBoards, selectedBoard } = useContext(BoardsContext);
  const setModal = useContext(ModalContext);

  async function submitDeleteCard() {
    const { cardId, setCardItems } = props;
    const response = await deleteCard(cardId);

    if (response.status != 201) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);


    const boardSelected = boardsResponse.find(board => board.id == selectedBoard.id);
    setCardItems(boardSelected.cards);

  }

  return (
    <form className="edit-card" method="POST">
      <div className="menu">
        <h2>Edit card</h2>
        <Button
          type="button"
          variant="red"
          onClick={() => setDeleteAction(true)}
        >
          Delete
        </Button>
      </div>

      {deleteAction && (
        <div className="warning-delete">
          <p className="warning__ask">
            Do you really want to delete this card?
          </p>
          <p className="warning__message">This action cannot be undone</p>

          <div className="btn-group">
            <Button type="button" variant="red" onClick={() => submitDeleteCard()}>
              Continue
            </Button>
            <Button
              type="button"
              variant="gray"
              onClick={() => setDeleteAction(false)}
            >
              Close
            </Button>
          </div>
        </div>
      )}

      <TextField
        type="text"
        name="name"
        label="Name"
        placeholder="New name"
      />

      <Button type="submit" variant="blue">
        Update
      </Button>
    </form>
  );
}
