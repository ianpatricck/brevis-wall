/* ---------------------------------
 * Função que faz uma requisição e
 * atualiza ua task existente.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const moveTask = async (taskId, payload) => {
  try {
    const response = await api.patch("tasks/move/" + taskId, payload);
    const data = response.data;

    if (data.status == 200) {
      return data;
    }

  } catch (error) {
    return {
      status: error.statusCode,
      message: error.message
    };
  }
}

export { moveTask };
