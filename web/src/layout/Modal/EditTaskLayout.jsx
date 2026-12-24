/* ---------------------------------
 * Layout para editar uma tarefa
 * ---------------------------------
 * Formulário EditTaskLayout para
 * editar propriedades da task ou
 * excluir.
 *
 */

import "./EditTaskLayout.css";
import { TextField } from "@/components/TextField/TextField";
import { Button } from "@/components/Button/Button";
import { TextArea } from "@/components/TextArea/TextArea";
import { useContext, useState } from "preact/hooks";
import { ToastContext } from "@/context/ToastContext";
import { BoardsContext } from "@/context/BoardsContext";
import { ModalContext } from "@/context/ModalContext";
import { deleteTask } from "@/services/tasks/deleteTask";
import { getBoards } from "@/services/boards/getBoards";
import { updateTask } from "@/services/tasks/updateTask";

export function EditTaskLayout(props) {
  const [deleteAction, setDeleteAction] = useState(false);
  const [title, setTitle] = useState(props.taskTitle);
  const [description, setDescription] = useState(props.taskDescription);

  const { setUpdatedBoards, selectedBoard } = useContext(BoardsContext);
  const setToastMessage = useContext(ToastContext);
  const setModal = useContext(ModalContext);

  async function submitDeleteTask() {
    const { taskId, setCardItems } = props;
    const response = await deleteTask(taskId);

    if (response.status != 200) {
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

  async function submitEditTask(e) {
    e.preventDefault();

    const { taskId, setCardItems  } = props;

    if (!title.trim().length, !description.trim().length) {
      setToastMessage("Fields cannot be empty!", "DANGER");
      return;
    }

    const payload = {
      title: title,
      body: description,
      hex_bgcolor: "#000000"
    };

    const response = await updateTask(taskId, payload);

    if (response.status != 200) {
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
    <form className="edit-task" method="POST" onSubmit={submitEditTask}>
      <div className="menu">
        <h2>Edit task</h2>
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
            Do you really want to delete this task?
          </p>
          <p className="warning__message">This action cannot be undone</p>

          <div className="btn-group">
            <Button
              type="button"
              variant="red"
              onClick={submitDeleteTask}
            >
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
        name="title"
        label="Title"
        placeholder="New title"
        value={title}
        onChange={(e) => setTitle(e.target.value)}
      />

      <TextArea
        value={description}
        onChange={(e) => setDescription(e.target.value)}
      />

      <Button type="submit" variant="blue">
        Update
      </Button>
    </form>
  );
}
