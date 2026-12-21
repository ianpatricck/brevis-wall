/* ---------------------------------
 * Layout para criar um board
 * ---------------------------------
 * Formulário para registrar um novo
 * board dentro do quadro selecionado.
 *
 */

import "./CreateBoardLayout.css";
import { ToastContext } from "@/context/ToastContext";
import { BoardsContext } from "@/context/BoardsContext";
import { ModalContext } from "@/context/ModalContext";
import { TextField } from "@/components/TextField/TextField";
import { Button } from "@/components/Button/Button";
import { useContext, useState } from "preact/hooks";
import { createBoard } from "@/services/boards/createBoard";
import { getBoards } from "@/services/boards/getBoards";

export function CreateBoardLayout() {

  const [name, setName] = useState("");
  const [description, setDescription] = useState("");

  const setToastMessage = useContext(ToastContext);
  const { setUpdatedBoards } = useContext(BoardsContext);

  const setModal = useContext(ModalContext);

  async function createBoardSubmit(e) {
    e.preventDefault();

    if (!name.trim().length || !description.trim().length) {
      setToastMessage("Fields cannot be empty!", "DANGER");
      return;
    }

    const payload = {
      name: name,
      description: description
    };


    const response = await createBoard(payload);

    if (response.status != 201) {
      setToastMessage(response.message, "DANGER");
      return;
    }

    setToastMessage(response.message, "SUCCESS");
    setModal(false, null);

    const boardsResponse = await getBoards();
    setUpdatedBoards(boardsResponse);

  }

  return (
    <form className="new-board" method="POST" onSubmit={createBoardSubmit}>
      <h2>Create a new board</h2>

      <TextField
        type="text"
        name="name"
        label="Name"
        placeholder="New name"
        onChange={(e) => setName(e.target.value)}
      />

      <TextField
        type="text"
        name="description"
        label="Description"
        placeholder="New description"
        onChange={(e) => setDescription(e.target.value)}
      />
      <Button type="submit" variant="blue">Create</Button>
    </form>
  );
}
