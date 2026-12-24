/* ---------------------------------
 * Função que faz uma requisição e
 * deleta uma task selecionada.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const deleteTask = async (taskId) => {
  try {
    const response = await api.delete("/tasks/" + taskId);
    const data = response.data ?? [];

    if (data.status == 200) {
      return data;
    }

  } catch (error) {
    console.error(error);
    return [];
  }
}

export { deleteTask };
