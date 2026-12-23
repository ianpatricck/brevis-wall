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
import { deleteBoard } from "@/services/boards/deleteBoard";

export function EditBoardLayout(props) {
  const [deleteAction, setDeleteAction] = useState(false);
  const setToastMessage = useContext(ToastContext);
  const { setUpdatedBoards, setSelectedBoard } = useContext(BoardsContext);
  const setModal = useContext(ModalContext);

  async function submitDeleteBoard() {
    const { boardId } = props;
    const response = await deleteBoard(boardId);

    if (response.status != 201) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

    setSelectedBoard(null);
  }

  return (
    <form className="edit-card" method="POST">
      <div className="menu">
        <h2>Edit board</h2>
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
            Do you really want to delete this board?
          </p>
          <p className="warning__message">This action cannot be undone</p>

          <div className="btn-group">
            <Button type="button" variant="red" onClick={() => submitDeleteBoard()}>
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

      <TextField
        type="text"
        name="description"
        label="Description"
        placeholder="New description"
        onChange={(e) => setDescription(e.target.value)}
      />

      <Button type="submit" variant="blue">Update</Button>
    </form>
  );
}
