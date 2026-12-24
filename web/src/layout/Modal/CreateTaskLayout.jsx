/* ---------------------------------
 * Layout para criar uma tarefa
 * ---------------------------------
 * Formulário CreateTaskLayout para
 * criar uma task.
 *
 */

import "./CreateTaskLayout.css";
import { TextField } from "@/components/TextField/TextField";
import { Button } from "@/components/Button/Button";
import { TextArea } from "@/components/TextArea/TextArea";
import { ToastContext } from "@/context/ToastContext";
import { useContext, useState } from "preact/hooks";
import { createTask } from "@/services/tasks/createTasks";
import { getBoards } from "@/services/boards/getBoards";
import { BoardsContext } from "@/context/BoardsContext";
import { ModalContext } from "@/context/ModalContext";

export function CreateTaskLayout(props) {

  const [title, setTitle] = useState("");
  const [description, setDescription] = useState("");

  const setToastMessage = useContext(ToastContext);
  const { setUpdatedBoards } = useContext(BoardsContext);
  const setModal = useContext(ModalContext);

  async function submitCreateTask(e) {
    const { boardId, cardId, setCardItems } = props;

    e.preventDefault();

    if (!title.trim().length || !description.trim().length) {
      setToastMessage("Fields cannot be empty!", "DANGER");
      return;
    }

    const payload = {
      title: title,
      hex_bgcolor: "#000000",
      body: description,
      card: cardId
    };

    const response = await createTask(payload);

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
    <form className="create-task" method="POST" onSubmit={submitCreateTask}>

      <h2>Create a new task</h2>

      <TextField
        type="text"
        name="title"
        label="Title"
        placeholder="New title"
        onChange={(e) => setTitle(e.target.value)}
      />

      <TextArea
        onChange={(e) => setDescription(e.target.value)}
      />

      <Button type="submit" variant="blue">
        Update
      </Button>
    </form>
  );
}
