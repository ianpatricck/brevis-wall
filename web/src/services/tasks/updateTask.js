/* ---------------------------------
 * Função que faz uma requisição e
 * atualiza ua task existente.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const updateTask = async (taskId, payload) => {
  try {
    const response = await api.put("tasks/" + taskId, payload);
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

export { updateTask };
