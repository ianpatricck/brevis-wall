/* ---------------------------------
 * Função que faz uma requisição e
 * cria uma task em um determinado
 * card.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const createTask = async (payload) => {
  try {
    const response = await api.post("tasks/create", payload);
    const data = response.data;

    if (data.status == 201) {
      return data;
    }

  } catch (error) {
    return {
      status: error.statusCode,
      message: error.message
    };
  }
}

export { createTask };
