/* ---------------------------------
 * Layout para editar um board
 * ---------------------------------
 * Formulário EditBoardLayout para
 * editar propriedades do board ou
 * excluir.
 *
 */

import "./EditBoardLayout.css";
import { TextField } from "@/components/TextField/TextField";
import { TextArea } from "@/components/TextArea/TextArea";
import { Button } from "@/components/Button/Button";
import { useContext, useState } from "preact/hooks";
import { ToastContext } from "@/context/ToastContext";
import { BoardsContext } from "@/context/BoardsContext";
import { ModalContext } from "@/context/ModalContext";
import { getBoards } from "@/services/boards/getBoards";
import { deleteBoard } from "@/services/boards/deleteBoard";
import { updateBoard } from "@/services/boards/updateBoard";

export function EditBoardLayout(props) {
  const setModal = useContext(ModalContext);
  const {
    setUpdatedBoards,
    selectedBoard,
    setSelectedBoard
  } = useContext(BoardsContext);

  const setToastMessage = useContext(ToastContext);

  const [deleteAction, setDeleteAction] = useState(false);
  const [name, setName] = useState(selectedBoard.name);
  const [description, setDescription] = useState(selectedBoard.description);

  async function submitDeleteBoard() {
    const { boardId } = props;
    const response = await deleteBoard(boardId);

    if (response.status != 200) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

    setSelectedBoard(null);
  }

  async function submitEditBoard(e) {
    e.preventDefault();

    const { boardId } = props;

    if (!name.trim().length || !description.trim().length) {
      setToastMessage("Fields cannot be empty!", "DANGER");
      return;
    }

    const payload = {
      name: name,
      description: description
    };

    const response = await updateBoard(boardId, payload);

    if (response.status != 200) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

    const boardSelected = boardsResponse.find(board => board.id == boardId);
    setSelectedBoard(boardSelected);
  }

  return (
    <form className="edit-board" method="POST" onSubmit={submitEditBoard}>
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
        value={name}
        onChange={(e) => setName(e.target.value)}
      />

      <TextArea
        value={description}
        onChange={(e) => setDescription(e.target.value)}
      />

      <Button type="submit" variant="blue">Update</Button>
    </form>
  );
}
